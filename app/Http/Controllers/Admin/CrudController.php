<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;

/**
 * CRUD generik untuk master data admin. Subclass cukup mendefinisikan
 * $model, $title, $route, fields() dan columns().
 *
 * Tipe field: text, number, date, textarea, select, checkbox, image, file, multiselect
 */
abstract class CrudController extends Controller
{
    protected string $model;
    protected string $title;
    protected string $route;

    abstract protected function fields(): array;
    abstract protected function columns(): array;

    protected function query()
    {
        $class = $this->model;
        return $class::query()->latest('id');
    }

    public function index(Request $request)
    {
        // Semua baris dikirim; live search + pagination berjalan di browser (fitmeal-ui.js).
        return view('admin.crud.index', [
            'items'   => $this->query()->get(),
            'title'   => $this->title,
            'route'   => $this->route,
            'columns' => $this->columns(),
        ]);
    }

    public function create()
    {
        $class = $this->model;
        return $this->form(new $class);
    }

    protected function find($id): Model
    {
        return $this->query()->findOrFail($id);
    }

    public function edit($id)
    {
        return $this->form($this->find($id));
    }

    protected function form(Model $item)
    {
        $fields = $this->fields();
        $values = [];

        foreach ($fields as $name => $f) {
            if (isset($f['relation'])) {
                $default = $item->exists ? $item->{$f['relation']}->pluck('id')->all() : [];
            } else {
                $default = $item->exists ? $item->{$name} : ($f['default'] ?? null);
            }
            if ($default instanceof \DateTimeInterface) {
                $default = $default->format('Y-m-d');
            }
            $values[$name] = old($name, $default);
        }

        return view('admin.crud.form', [
            'item' => $item, 'title' => $this->title, 'route' => $this->route,
            'fields' => $fields, 'values' => $values,
        ]);
    }

    public function store(Request $request)
    {
        $class = $this->model;
        $item = $class::create($this->data($request));
        $this->syncRelations($item, $request);

        return redirect()->route($this->route . '.index')->with('success', $this->title . ' berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $item = $this->find($id);
        $data = $this->data($request, $item);

        $item->update($data);
        $this->syncRelations($item, $request);

        return redirect()->route($this->route . '.index')->with('success', $this->title . ' berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $item = $this->find($id);

        try {
            $item->delete();
        } catch (QueryException $e) {
            return back()->with('error', 'Data tidak dapat dihapus karena masih dipakai data lain.');
        }

        foreach ($this->fields() as $name => $f) {
            if (in_array($f['type'], ['image', 'file'], true) && $item->{$name}) {
                Storage::disk('public')->delete($item->{$name});
            }
        }

        return back()->with('success', 'Data berhasil dihapus.');
    }

    /** Validasi + susun data siap simpan. */
    protected function data(Request $request, ?Model $existing = null): array
    {
        $rules = [];
        foreach ($this->fields() as $name => $f) {
            $rules[$name] = $f['rules'] ?? 'nullable';
            if ($f['type'] === 'multiselect') {
                $rules[$name . '.*'] = 'exists:' . $f['table'] . ',id';
            }
        }
        $validated = $request->validate($rules);

        $data = [];
        foreach ($this->fields() as $name => $f) {
            switch ($f['type']) {
                case 'multiselect':
                    break;
                case 'checkbox':
                    $data[$name] = $request->boolean($name);
                    break;
                case 'image':
                case 'file':
                    if ($request->hasFile($name)) {
                        $data[$name] = $request->file($name)->store($f['dir'] ?? 'uploads', 'public');
                        if ($existing && $existing->{$name}) {
                            Storage::disk('public')->delete($existing->{$name});
                        }
                    }
                    break;
                default:
                    $data[$name] = $validated[$name] ?? null;
            }
        }

        return $data;
    }

    protected function syncRelations(Model $item, Request $request): void
    {
        foreach ($this->fields() as $name => $f) {
            if (isset($f['relation'])) {
                $item->{$f['relation']}()->sync($request->input($name, []));
            }
        }
    }

    /** Thumbnail kecil untuk kolom gambar (inline style agar tidak bergantung pada purge Tailwind). */
    protected function thumb(?string $url): HtmlString
    {
        if (! $url) {
            return new HtmlString('-');
        }
        return new HtmlString('<img src="' . e($url) . '" alt="" style="height:48px;width:48px;object-fit:cover;border-radius:8px">');
    }
}
