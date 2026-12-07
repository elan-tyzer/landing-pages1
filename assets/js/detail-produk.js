const quantityInput = document.getElementById("jumlah");

const minusBtn = document.getElementById("minusBtn");
const plusBtn = document.getElementById("plusBtn");

minusBtn.addEventListener("click", function () {
  let currentValue = parseInt(quantityInput.value) || 1;

  if (currentValue > 1) {
    quantityInput.value = currentValue - 1;
  }
});

plusBtn.addEventListener("click", function () {
  let currentValue = parseInt(quantityInput.value) || 1;
  let maxValue = parseInt(quantityInput.max);

  if (currentValue < maxValue) {
    quantityInput.value = currentValue + 1;
  }
});

quantityInput.addEventListener("change", function () {
  let value = parseInt(this.value) || 1;
  let maxValue = parseInt(this.max);

  if (value < 1) {
    value = 1;
  }

  if (value > maxValue) {
    value = maxValue;
  }

  this.value = value;
});
