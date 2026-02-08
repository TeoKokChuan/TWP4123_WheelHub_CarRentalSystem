const methodSelect = document.getElementById('payment_method');
const tngBox = document.getElementById('tng_box');
const cardBox = document.getElementById('card_box');
const payBtn = document.getElementById('payBtn');
const methodHidden = document.getElementById('payment_method_hidden');

methodSelect.addEventListener('change', () => {

    tngBox.classList.add('d-none');
    cardBox.classList.add('d-none');
    payBtn.disabled = true;

    if (methodSelect.value === 'tng') {
        tngBox.classList.remove('d-none');
        payBtn.disabled = false;
    }

    if (methodSelect.value === 'card') {
        cardBox.classList.remove('d-none');
        payBtn.disabled = false;
    }

    methodHidden.value = methodSelect.value;
});