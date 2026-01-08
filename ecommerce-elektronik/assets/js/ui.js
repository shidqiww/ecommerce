document.addEventListener('DOMContentLoaded', function(){
  // Toggle payment upload visibility
  const payTransfer = document.getElementById('pay_transfer');
  const payEwallet = document.getElementById('pay_ewallet');
  const payCod = document.getElementById('pay_cod');
  const imageInput = document.querySelector('input[name="bukti"]');
  const imagePreview = document.getElementById('imagePreview');

  function updatePaymentUi(){
    const transferVisible = payTransfer && payTransfer.checked;
    if(imageInput){ imageInput.closest('.card').style.display = transferVisible ? 'block' : 'none'; }
  }
  if(payTransfer){ payTransfer.addEventListener('change', updatePaymentUi); }
  if(payEwallet){ payEwallet.addEventListener('change', updatePaymentUi); }
  if(payCod){ payCod.addEventListener('change', updatePaymentUi); }
  updatePaymentUi();

  // Place order opens confirm modal
  const placeBtn = document.getElementById('placeOrderBtn');
  if(placeBtn){
    placeBtn.addEventListener('click', function(e){
      // client-side validation: address selected or new address filled
      const hasSelected = !!document.querySelector('input[name="id_alamat"]:checked');
      const newNama = document.querySelector('input[name="nama_alamat"]')?.value.trim();
      const newAddr = document.querySelector('textarea[name="alamat"]')?.value.trim();
      if(!hasSelected && (!newNama || !newAddr)){
        alert('Silakan pilih alamat tersimpan atau isi alamat baru.');
        e.preventDefault();
        return;
      }
      // isi modal
      const subtotal = document.getElementById('subtotalVal')?.textContent || '0';
      const shipping = document.getElementById('shippingVal')?.textContent || '0';
      const discount = document.getElementById('discountVal')?.textContent || '0';
      const grand = document.getElementById('grandTotalVal')?.textContent || '0';

      const modalBody = document.getElementById('modalBody');
      modalBody.innerHTML = `
        <div class="d-flex justify-content-between"><div>Subtotal</div><div>Rp ${subtotal}</div></div>
        <div class="d-flex justify-content-between"><div>Ongkir</div><div>Rp ${shipping}</div></div>
        <div class="d-flex justify-content-between"><div>Diskon</div><div>- Rp ${discount}</div></div>
        <hr/>
        <div class="d-flex justify-content-between fw-bold"><div>Total</div><div>Rp ${grand}</div></div>
      `;
    });
  }

  // Confirm submit
  const confirmBtn = document.getElementById('confirmSubmitBtn');
  if(confirmBtn){
    confirmBtn.addEventListener('click', function(){
      // submit the form
      const f = document.querySelector('form');
      // append hidden inputs for shipping cost and discount
      let inp = document.querySelector('input[name="shipping_cost"]');
      if(!inp){ inp = document.createElement('input'); inp.type='hidden'; inp.name='shipping_cost'; f.appendChild(inp); }
      inp.value = parseInt(document.getElementById('kurirSelect').options[document.getElementById('kurirSelect').selectedIndex].dataset.cost || 10000);

      let d = document.querySelector('input[name="discount_amount"]');
      if(!d){ d = document.createElement('input'); d.type='hidden'; d.name='discount_amount'; f.appendChild(d); }
      d.value = appliedDiscount;

      let v = document.querySelector('input[name="voucher_code"]');
      if(!v){ v = document.createElement('input'); v.type='hidden'; v.name='voucher_code'; f.appendChild(v); }
      v.value = document.getElementById('voucherCode').value.trim();

      f.submit();
    });
  }

  // small UX: trigger updateTotals when voucher applied via AJAX
  const applyBtn = document.getElementById('applyVoucherBtn');
  if(applyBtn){ applyBtn.addEventListener('click', function(){ setTimeout(()=>{ const ev = new Event('change'); document.getElementById('kurirSelect')?.dispatchEvent(ev); },300); }); }
