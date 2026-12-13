const form = document.querySelector('#pesan');
if (form) {
  const list = document.querySelector('#penumpang');
  form.addEventListener('change', e => {
    if (e.target.name !== 'kursi[]') return;
    if (form.querySelectorAll('[name="kursi[]"]:checked').length > 4) e.target.checked = false;
    const dipilih = [...form.querySelectorAll('[name="kursi[]"]:checked')];
    const lama = {};
    list.querySelectorAll('input').forEach(i => lama[i.name] = i.value);
    list.replaceChildren(...dipilih.map(k => {
      const i = document.createElement('input');
      i.name = `nama[${k.value}]`;
      i.className = 'form-control mb-2';
      i.placeholder = `Nama penumpang kursi ${k.dataset.no}`;
      i.required = true;
      i.value = lama[i.name] || '';
      return i;
    }));
    document.querySelector('#total').textContent = 'Rp' + (dipilih.length * form.dataset.harga).toLocaleString('id-ID');
    document.querySelector('#lanjut').disabled = !dipilih.length;
  });
}

const tiket = document.querySelector('[data-kode]');
if (tiket) {
  document.querySelector('#cetak').onclick = () => print();
  document.querySelector('#salin').onclick = e => navigator.clipboard.writeText(tiket.dataset.kode).then(() => e.target.textContent = 'Tersalin');
}
