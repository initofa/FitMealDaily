{{-- Gaya halaman CRUD admin (diambil dari view CRUD lama, kini dipakai bersama oleh semua halaman master data). --}}
<style>
  .fp-rich-detail {
    display: grid;
    gap: 10px;
    margin-top: 12px;
    padding-top: 12px;
    border-top: 1px dashed rgba(19, 98, 34, .18);
    font-size: 13px;
    text-align: left;
  }
  .fp-rich-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 8px 14px;
  }
  @media (max-width: 540px) {
    .fp-rich-grid { grid-template-columns: 1fr; }
  }
  .fp-rich-box {
    background: #FBF4E4;
    border: 1px solid rgba(19, 98, 34, .14);
    border-radius: 12px;
    padding: 8px 11px;
  }
  .fp-rich-box.full {
    grid-column: 1 / -1;
  }
  .fp-rich-k {
    display: block;
    font-size: 10.5px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .04em;
    color: #526856;
    margin-bottom: 2px;
  }
  .fp-rich-v {
    font-weight: 700;
    color: #1E3322;
    word-break: break-word;
    white-space: pre-line;
  }
  .fp-rich-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
    margin-top: 4px;
  }
  .fp-rich-tag {
    display: inline-flex;
    align-items: center;
    padding: 3px 9px;
    border-radius: 999px;
    background: #EDF6EE;
    border: 1px solid rgba(19, 98, 34, .2);
    color: #136222;
    font-size: 11.5px;
    font-weight: 700;
  }
  .fp-rich-tag.gold {
    background: #FFF8E7;
    color: #8A5A07;
    border-color: rgba(247, 189, 83, .7);
  }

  .fp-table th,
  .fp-table td,
  .fp-table th.r,
  .fp-table td.r {
    text-align: center !important;
    vertical-align: middle !important;
  }
  @media (max-width: 768px) {
    .fp-table th,
    .fp-table td,
    .fp-table th.r,
    .fp-table td.r {
      text-align: left !important;
    }
  }

  .fp-table td.acts-td .fp-acts {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 6px !important;
    flex-wrap: nowrap !important;
    white-space: nowrap !important;
    width: auto;
  }
  .fp-table td.acts-td .fp-acts > form {
    display: inline-flex !important;
    margin: 0 !important;
    flex-shrink: 0;
  }
  .fp-table td.acts-td .fp-acts > * {
    flex-shrink: 0;
  }

  .fm-icon-toggle {
    width: 34px;
    height: 34px;
    padding: 0;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    border: 1.5px solid transparent;
    transition: background .16s ease, color .16s ease, border-color .16s ease;
    flex-shrink: 0;
  }
  .fm-icon-toggle.is-active {
    background: #FFF8E7;
    color: #9A6306;
    border-color: rgba(247, 189, 83, .75);
  }
  .fm-icon-toggle.is-active:hover {
    background: #F7BD53;
    color: #07260D;
    border-color: #F7BD53;
  }
  .fm-icon-toggle.is-inactive {
    background: #EDF6EE;
    color: #136222;
    border-color: rgba(19, 98, 34, .25);
  }
  .fm-icon-toggle.is-inactive:hover {
    background: #136222;
    color: #FFFFFF;
    border-color: #136222;
  }

  @if(in_array($route ?? '', ['admin.kategori-pengeluaran', 'admin.dapur'], true) || request()->routeIs('admin.kategori-pengeluaran.*', 'admin.dapur.*'))
    [data-fp-detail],
    .fp-iconbtn.is-detail {
      display: none !important;
    }
  @endif
</style>
