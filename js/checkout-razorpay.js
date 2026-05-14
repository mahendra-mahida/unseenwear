(function () {
const form = document.getElementById('checkout-form');
const payRazorpayBtn = document.getElementById('pay-razorpay-btn');
const retryPaymentBtn = document.getElementById('retry-payment-btn');
const payBtnContent = document.getElementById('pay-btn-content');
const payBtnLoading = document.getElementById('pay-btn-loading');
const feedback = document.getElementById('payment-feedback');
const totalInput = document.getElementById('order-total-input');
if (!form || !payRazorpayBtn || !totalInput) return;
let razorpayBusy = false;

function setFeedback(message, isError) {
if (!feedback) return;
feedback.textContent = message || '';
feedback.classList.toggle('is-error', !!isError);
feedback.classList.toggle('is-success', !isError && !!message);
}

function setLoadingState(isLoading) {
if (payRazorpayBtn) payRazorpayBtn.disabled = isLoading;
if (payBtnContent) payBtnContent.hidden = isLoading;
if (payBtnLoading) payBtnLoading.hidden = !isLoading;
}

function showRetry(show) {
if (retryPaymentBtn) retryPaymentBtn.hidden = !show;
}

function getField(name) {
return form.querySelector('[name="' + name + '"]');
}

function collectBillingData() {
return {
fullname: (getField('fullname') || {}).value || '',
email: (getField('email') || {}).value || '',
phone: (getField('phone') || {}).value || '',
address: (getField('address') || {}).value || '',
city: (getField('city') || {}).value || '',
total: totalInput.value
};
}

function validateBillingData(data) {
if (!data.fullname.trim() || !data.email.trim() || !data.phone.trim() || !data.address.trim() || !data.city.trim())
return 'Please fill all billing fields before payment.';
const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
if (!emailPattern.test(data.email.trim())) return 'Please enter a valid email address.';
const phoneDigits = data.phone.replace(/\D/g, '');
if (phoneDigits.length < 10) return 'Please enter a valid mobile number.';
return '';
}

function postJson(url, payload) {
return fetch(url, {
method: 'POST',
headers: {'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest'},
credentials: 'same-origin',
body: JSON.stringify(payload)
}).then(res => res.json().then(data => ({ok: res.ok, data: data})));
}

function handlePayment() {
if (razorpayBusy) return;
const cfg = window.bwRazorpayConfig || {};
if (!cfg.key) {setFeedback('Razorpay key is missing. Please contact support.', true); return;}
const billing = collectBillingData();
const validationError = validateBillingData(billing);
if (validationError) {setFeedback(validationError, true); return;}
razorpayBusy = true;
setLoadingState(true);
showRetry(false);
setFeedback('Preparing secure payment...', false);
postJson('create_razorpay_order.php', billing).then(response => {
if (!response.ok || !response.data || !response.data.success)
throw new Error((response.data && response.data.message) || 'Unable to create payment order.');
const orderData = response.data;
const options = {key: cfg.key, amount: orderData.amount, currency: orderData.currency || 'INR', name: 'Unseenwear', description: 'Checkout Payment', order_id: orderData.razorpay_order_id, prefill: {name: billing.fullname, email: billing.email, contact: billing.phone}, notes: {local_order_ref: String(orderData.transaction_id || '')}, method: {upi: true, card: true, netbanking: true, wallet: true}, theme: {color: '#111111'}, handler: paymentResp => {setFeedback('Verifying payment...', false); postJson('verify_razorpay_payment.php', {razorpay_payment_id: paymentResp.razorpay_payment_id, razorpay_order_id: paymentResp.razorpay_order_id, razorpay_signature: paymentResp.razorpay_signature}).then(verifyResp => {if (!verifyResp.ok || !verifyResp.data || !verifyResp.data.success) throw new Error((verifyResp.data && verifyResp.data.message) || 'Payment verification failed.'); setFeedback('Payment successful. Redirecting...', false); const successUrl = 'success.php?order_id=' + encodeURIComponent(verifyResp.data.order_id) + '&payment_id=' + encodeURIComponent(verifyResp.data.payment_id || '') + '&amount=' + encodeURIComponent(verifyResp.data.amount || '') + '&payment_status=paid'; window.location.href = successUrl;}).catch(verifyErr => {razorpayBusy = false; setLoadingState(false); showRetry(true); setFeedback(verifyErr.message || 'Payment verification failed. Please contact support.', true);});}, modal: {ondismiss: () => {razorpayBusy = false; setLoadingState(false); showRetry(true); setFeedback('Payment cancelled. You can retry.', true);}}};
const rzp = new Razorpay(options);
rzp.on('payment.failed', resp => {razorpayBusy = false; setLoadingState(false); showRetry(true); const err = resp && resp.error ? resp.error.description : 'Payment failed. Please retry.'; setFeedback(err, true);});
setFeedback('Opening Razorpay...', false);
rzp.open();
}).catch(err => {razorpayBusy = false; setLoadingState(false); showRetry(true); setFeedback(err.message || 'Unable to start payment. Please retry.', true);});
}

form.addEventListener('submit', event => {event.preventDefault(); handlePayment();});
if (payRazorpayBtn) payRazorpayBtn.addEventListener('click', handlePayment);
if (retryPaymentBtn) retryPaymentBtn.addEventListener('click', handlePayment);
})();
