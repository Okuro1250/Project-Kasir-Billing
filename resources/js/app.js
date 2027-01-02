//

const paymentAmount = document.querySelector('[data-payment-amount]');
const paymentMethod = document.querySelector('[data-payment-method]');
const paymentChange = document.querySelector('[data-payment-change]');

if (paymentAmount && paymentMethod && paymentChange) {
    const formatRupiah = (amount) => `Rp ${new Intl.NumberFormat('id-ID').format(amount)}`;

    const updatePaymentChange = () => {
        const received = Number(paymentAmount.value) || 0;
        const remaining = Number(paymentAmount.dataset.remaining) || 0;
        const isCash = paymentMethod.selectedOptions[0]?.dataset.isTunai === '1';
        const change = isCash ? Math.max(0, received - remaining) : 0;

        paymentChange.textContent = formatRupiah(change);
    };

    paymentAmount.addEventListener('input', updatePaymentChange);
    paymentMethod.addEventListener('change', updatePaymentChange);
    updatePaymentChange();
}
