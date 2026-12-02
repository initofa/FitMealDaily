{{-- Gaya halaman CRUD admin (diambil dari view CRUD lama, kini dipakai bersama oleh semua halaman master data). --}}
<style>
  .fm-form-wrap {
    max-width: 740px;
    margin: 0 auto;
  }
  .fm-crumb {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 12px;
    font-size: 13px;
    font-weight: 700;
    color: #526856;
    text-decoration: none;
    transition: color .18s ease;
  }
  .fm-crumb:hover {
    color: #136222;
  }
  .fm-card {
    background: #FFFFFF;
    border: 1px solid rgba(19, 98, 34, .14);
    border-radius: 22px;
    box-shadow: 0 14px 36px -18px rgba(7, 38, 13, .18);
    overflow: hidden;
  }
  .fm-head {
    background: linear-gradient(135deg, #166F27 0%, #136222 100%);
    padding: 22px 26px;
    color: #FFFFFF;
    text-align: center;
  }
  .fm-head h1 {
    margin: 0;
    font-size: 20px;
    font-weight: 800;
    letter-spacing: -.01em;
    color: #FFFFFF;
    text-align: center;
  }
  .fm-body {
    padding: 24px 26px 26px;
    display: grid;
    gap: 16px;
  }
  @media (max-width: 600px) {
    .fm-head { padding: 18px 20px; }
    .fm-body { padding: 20px 18px 22px; }
  }
  .fm-two {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
  }
  @media (max-width: 600px) {
    .fm-two { grid-template-columns: 1fr; }
  }
  .fm-field {
    display: flex;
    flex-direction: column;
    gap: 6px;
  }
  .fm-label {
    font-size: 13px;
    font-weight: 700;
    color: #1E3322;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    flex-wrap: wrap;
  }
  .fm-input {
    width: 100%;
    min-height: 44px;
    padding: 10px 14px;
    border-radius: 13px;
    border: 1.5px solid rgba(19, 98, 34, .18);
    background: #FCFDFC;
    color: #1E3322;
    font-size: 14px;
    font-weight: 600;
    font-family: inherit;
    transition: border-color .18s ease, box-shadow .18s ease, background .18s ease;
    box-sizing: border-box;
  }
  textarea.fm-input {
    min-height: 96px;
    resize: vertical;
    line-height: 1.5;
  }
  .fm-input:focus {
    outline: none;
    background: #FFFFFF;
    border-color: #136222;
    box-shadow: 0 0 0 3.5px rgba(19, 98, 34, .12);
  }
  .fm-input.err {
    border-color: #DC2626;
    background: #FEF2F2;
  }
  .fm-date-err {
    margin: 2px 0 0;
    font-size: 12px;
    font-weight: 700;
    color: #DC2626;
  }
  .fm-affix {
    position: relative;
    display: flex;
    align-items: center;
  }
  .fm-affix-tag {
    position: absolute;
    font-size: 12.5px;
    font-weight: 800;
    color: #526856;
    pointer-events: none;
  }
  .fm-affix-tag.left { left: 14px; }
  .fm-affix-tag.right { right: 14px; }
  .fm-affix .fm-input.has-left { padding-left: 44px; }
  .fm-affix .fm-input.has-right { padding-right: 54px; }

  .fm-switch-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    padding: 13px 16px;
    border-radius: 14px;
    border: 1.5px solid rgba(19, 98, 34, .16);
    background: #FBF4E4;
    cursor: pointer;
    user-select: none;
    transition: all .18s ease;
  }
  .fm-switch-card:hover {
    border-color: rgba(19, 98, 34, .38);
  }
  .fm-switch-card:has(input:checked) {
    background: #EDF6EE;
    border-color: #136222;
  }
  .fm-switch-text {
    font-size: 13.5px;
    font-weight: 700;
    color: #1E3322;
    line-height: 1.35;
  }
  .fm-switch-ui {
    position: relative;
    width: 44px;
    height: 24px;
    flex-shrink: 0;
  }
  .fm-switch-ui input {
    position: absolute;
    opacity: 0;
    width: 0;
    height: 0;
  }
  .fm-switch-track {
    position: absolute;
    inset: 0;
    border-radius: 999px;
    background: #CBD5CE;
    transition: background .2s ease;
  }
  .fm-switch-track::after {
    content: "";
    position: absolute;
    top: 3px;
    left: 3px;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: #FFFFFF;
    box-shadow: 0 2px 5px rgba(0, 0, 0, .18);
    transition: transform .2s ease;
  }
  .fm-switch-ui input:checked + .fm-switch-track {
    background: #136222;
  }
  .fm-switch-ui input:checked + .fm-switch-track::after {
    transform: translateX(20px);
  }

  .fm-check-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 9px;
  }
  @media (max-width: 600px) {
    .fm-check-grid { grid-template-columns: 1fr; }
  }
  .fm-check-item {
    position: relative;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 11px 13px;
    border-radius: 13px;
    border: 1.5px solid rgba(19, 98, 34, .16);
    background: #FCFDFC;
    cursor: pointer;
    user-select: none;
    transition: all .16s ease;
  }
  .fm-check-item:hover {
    border-color: rgba(19, 98, 34, .38);
    background: #F6FBF7;
  }
  .fm-check-item:has(input:checked) {
    background: #EDF6EE;
    border-color: #136222;
    box-shadow: 0 4px 12px -6px rgba(19, 98, 34, .35);
  }
  .fm-check-item input {
    position: absolute;
    opacity: 0;
    pointer-events: none;
  }
  .fm-check-box {
    width: 20px;
    height: 20px;
    border-radius: 6px;
    border: 1.8px solid rgba(19, 98, 34, .35);
    background: #FFFFFF;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: all .16s ease;
  }
  .fm-check-box svg {
    width: 13px;
    height: 13px;
    stroke: #FFFFFF;
    stroke-width: 3;
    fill: none;
    opacity: 0;
    transform: scale(.7);
    transition: all .16s ease;
  }
  .fm-check-item:has(input:checked) .fm-check-box {
    background: #136222;
    border-color: #136222;
  }
  .fm-check-item:has(input:checked) .fm-check-box svg {
    opacity: 1;
    transform: scale(1);
  }
  .fm-check-label {
    font-size: 13px;
    font-weight: 700;
    color: #1E3322;
    line-height: 1.35;
  }

  .fm-upload-row {
    display: flex;
    align-items: center;
    gap: 14px;
    flex-wrap: wrap;
  }
  .fm-preview {
    width: 72px;
    height: 72px;
    border-radius: 14px;
    object-fit: cover;
    border: 1.5px solid rgba(19, 98, 34, .18);
    background: #FBF4E4;
  }

  .fm-foot {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
    margin-top: 8px;
    padding-top: 18px;
    border-top: 1px solid rgba(19, 98, 34, .12);
  }
  .fm-btn-half {
    width: 100%;
    height: 46px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 13px;
    font-size: 14px;
    font-weight: 800;
    font-family: inherit;
    text-decoration: none;
    cursor: pointer;
    transition: all .18s ease;
    box-sizing: border-box;
  }
  .fm-btn-cancel {
    background: #FFFFFF;
    color: #1E3322;
    border: 1.5px solid rgba(19, 98, 34, .24);
  }
  .fm-btn-cancel:hover {
    background: #FBF4E4;
    border-color: #136222;
  }
  .fm-btn-save {
    background: #136222;
    color: #FFFFFF;
    border: 1.5px solid #136222;
    box-shadow: 0 8px 18px -8px rgba(19, 98, 34, .55);
  }
  .fm-btn-save:hover:not(:disabled) {
    background: #0D4618;
    border-color: #0D4618;
  }
  .fm-btn-save:disabled {
    background: #B8C7BC;
    border-color: #B8C7BC;
    color: #F4F7F5;
    box-shadow: none;
    cursor: not-allowed;
    pointer-events: none;
  }
</style>
