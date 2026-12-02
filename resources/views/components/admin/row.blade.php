{{--
  Satu baris tabel + tombol aksi. Sel (<td data-label="...">) diisi lewat slot.
    details  : ['Label' => 'nilai', ...] untuk popup detail; kosongkan + noDetail=true bila tidak perlu popup.
    $aksi    : slot tambahan di sebelum tombol ubah/hapus (mis. tombol aktif/nonaktif).
--}}
@props(['edit', 'destroy', 'details' => [], 'noDetail' => false])
<tr data-fp-item @if($noDetail) data-no-detail @endif>
    {{ $slot }}
    <td class="r acts-td">
        <div class="fp-acts">
            {{ $aksi ?? '' }}
            <x-fp-icon-btn type="edit" :href="$edit" label="Ubah data" />
            <x-fp-icon-btn type="delete" :action="$destroy" label="Hapus data" confirm="Hapus data ini?" />
        </div>
        @unless($noDetail)
            <template data-fp-full-detail>
                <div class="fp-rich-detail">
                    <div class="fp-rich-grid">
                        @foreach($details as $label => $nilai)
                            <div class="fp-rich-box">
                                <span class="fp-rich-k">{{ $label }}</span>
                                <span class="fp-rich-v">{{ $nilai }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </template>
        @endunless
    </td>
</tr>
