// app.js - Interaktivitas: search, sort, pagination, modal, validasi
(function(){
  const data = window.__DATA__ || [];
  const table = document.getElementById('karyawanTable');
  const tbody = table.querySelector('tbody');
  const searchInput = document.getElementById('searchInput');
  const pagination = document.getElementById('pagination');

  // STATE
  let state = {
    q: '',
    sortKey: 'id',
    sortDir: 'desc', // 'asc' | 'desc'
    page: 1,
    perPage: 10
  };

  // UTIL
  const normalize = s => (s || '').toString().toLowerCase();
  function compare(a, b, key){
    const av = (a[key] ?? '').toString();
    const bv = (b[key] ?? '').toString();
    if (!isNaN(av) && !isNaN(bv)) {
      return Number(av) - Number(bv);
    }
    return av.localeCompare(bv, 'id', {sensitivity:'base'});
  }

  function filterSortPaginate(){
    const q = normalize(state.q);
    let rows = data.filter(r => {
      const text = `${r.id} ${r.nama} ${r.jabatan} ${r.email} ${r.telepon}`.toLowerCase();
      return text.includes(q);
    });

    rows.sort((a,b)=>{
      const res = compare(a,b,state.sortKey);
      return state.sortDir === 'asc' ? res : -res;
    });

    const total = rows.length;
    const pages = Math.max(1, Math.ceil(total / state.perPage));
    if (state.page > pages) state.page = pages;

    const start = (state.page - 1) * state.perPage;
    const slice = rows.slice(start, start + state.perPage);

    // Render body
    tbody.innerHTML = slice.map(r => `
      <tr data-id="${r.id}">
        <td>${r.id}</td>
        <td>${escapeHtml(r.nama)}</td>
        <td>${escapeHtml(r.jabatan)}</td>
        <td>${escapeHtml(r.email)}</td>
        <td>${escapeHtml(r.telepon)}</td>
        <td class="actions">
          <button class="btn btn-sm btn-secondary btn-edit"
            data-id="${r.id}"
            data-nama="${escapeAttr(r.nama)}"
            data-jabatan="${escapeAttr(r.jabatan)}"
            data-email="${escapeAttr(r.email)}"
            data-telepon="${escapeAttr(r.telepon)}"
          >Edit</button>
          <button class="btn btn-sm btn-danger btn-delete" data-id="${r.id}">Hapus</button>
        </td>
      </tr>
    `).join('');

    // Bind action buttons again
    bindRowActions();

    // Render pagination
    renderPagination(pages);
  }

  function renderPagination(pages){
    const btns = [];
    const makeBtn = (p, label=p) => `<button data-page="${p}" class="${p===state.page?'active':''}">${label}</button>`;
    if (pages > 1){
      btns.push(makeBtn(Math.max(1, state.page-1), '«'));
      for (let p=1; p<=pages; p++){
        if (p===1 || p===pages || Math.abs(p-state.page)<=2){
          btns.push(makeBtn(p));
        } else if (Math.abs(p-state.page)===3){
          btns.push(`<span>…</span>`);
        }
      }
      btns.push(makeBtn(Math.min(pages, state.page+1), '»'));
    }
    pagination.innerHTML = btns.join('');
  }

  // Search
  searchInput.addEventListener('input', e => {
    state.q = e.target.value;
    state.page = 1;
    filterSortPaginate();
  });

  // Sort
  document.querySelectorAll('th.sortable').forEach(th => {
    th.addEventListener('click', () => {
      const key = th.getAttribute('data-key');
      if (state.sortKey === key){
        state.sortDir = state.sortDir === 'asc' ? 'desc' : 'asc';
      } else {
        state.sortKey = key;
        state.sortDir = 'asc';
      }
      filterSortPaginate();
    });
  });

  // Pagination click
  pagination.addEventListener('click', e => {
    if (e.target.tagName === 'BUTTON'){
      const p = parseInt(e.target.getAttribute('data-page'));
      if (!isNaN(p)){
        state.page = p;
        filterSortPaginate();
      }
    }
  });

  // Modal helpers
  const addModal = document.getElementById('addModal');
  const editModal = document.getElementById('editModal');
  const deleteModal = document.getElementById('deleteModal');

  function openModal(el){ el.classList.add('show'); }
  function closeModal(el){ el.classList.remove('show'); }

  document.querySelectorAll('[data-close]').forEach(btn=>{
    btn.addEventListener('click', ()=> closeModal(btn.closest('.modal')));
  });
  [addModal, editModal, deleteModal].forEach(m => {
    m.addEventListener('click', (e)=>{
      if (e.target === m) closeModal(m);
    });
  });

  document.getElementById('btnAdd').addEventListener('click', ()=> openModal(addModal));

  // Edit actions
  function bindRowActions(){
    document.querySelectorAll('.btn-edit').forEach(btn => {
      btn.addEventListener('click', () => {
        const id = btn.getAttribute('data-id');
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_nama').value = btn.getAttribute('data-nama');
        document.getElementById('edit_jabatan').value = btn.getAttribute('data-jabatan');
        document.getElementById('edit_email').value = btn.getAttribute('data-email');
        document.getElementById('edit_telepon').value = btn.getAttribute('data-telepon');
        openModal(editModal);
      });
    });

    document.querySelectorAll('.btn-delete').forEach(btn => {
      btn.addEventListener('click', () => {
        const id = btn.getAttribute('data-id');
        document.getElementById('delete_id').value = id;
        openModal(deleteModal);
      });
    });
  }
  bindRowActions();

  // Client-side form validation
  function attachValidation(form){
    form.addEventListener('submit', (e) => {
      let valid = true;
      form.querySelectorAll('input[required]').forEach(input => {
        const error = input.parentElement.querySelector('.error');
        error.textContent = '';
        if (!input.value.trim()) {
          error.textContent = 'Wajib diisi.';
          valid = false;
        }
      });
      const email = form.querySelector('input[name="email"]');
      if (email && email.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)){
        email.parentElement.querySelector('.error').textContent = 'Email tidak valid.';
        valid = false;
      }
      const tel = form.querySelector('input[name="telepon"]');
      if (tel && tel.value && !/^[0-9+\-\s]{8,20}$/.test(tel.value)){
        tel.parentElement.querySelector('.error').textContent = 'Nomor telepon tidak valid.';
        valid = false;
      }
      if (!valid) e.preventDefault();
    });
  }
  attachValidation(document.getElementById('addForm'));
  attachValidation(document.getElementById('editForm'));

  // Escape helpers
  function escapeHtml(s){
    return (s??'').toString().replace(/[&<>"']/g, m => ({
      '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'
    })[m]);
  }
  function escapeAttr(s){
    return escapeHtml(s).replace(/"/g,'&quot;');
  }

  // Auto-hide alert after 3s
  const alertBox = document.getElementById('alertBox');
  if (alertBox){
    setTimeout(()=>{ alertBox.style.display='none'; }, 3000);
  }

  // Initial render
  filterSortPaginate();
})();
