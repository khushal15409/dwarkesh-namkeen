/* Pay page: opens Razorpay Checkout for the server-made order and posts the signed result back for checking. */
(function () {
  'use strict';
  var root = document.getElementById('dnPay');
  if (!root || !root.dataset.checkout) return;

  var options = JSON.parse(root.dataset.checkout);
  var button = root.querySelector('[data-pay]');
  var form = root.querySelector('[data-pay-form]');
  var error = root.querySelector('[data-pay-error]');

  function setBusy(busy) {
    button.disabled = busy;
    button.setAttribute('aria-busy', busy ? 'true' : 'false');
  }

  options.handler = function (result) {
    ['razorpay_order_id', 'razorpay_payment_id', 'razorpay_signature'].forEach(function (name) {
      form.elements[name].value = result[name] || '';
    });
    form.submit();
  };
  options.modal = { ondismiss: function () { setBusy(false); } };

  function open() {
    if (typeof window.Razorpay !== 'function') {
      error.hidden = false;
      return;
    }
    error.hidden = true;
    setBusy(true);
    var checkout = new window.Razorpay(options);
    checkout.on('payment.failed', function () {
      error.hidden = false;
      setBusy(false);
    });
    checkout.open();
  }

  button.addEventListener('click', open);
})();
