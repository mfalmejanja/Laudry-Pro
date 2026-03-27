// Real-time total price calculation
const checkboxes = document.querySelectorAll('input[type=checkbox]');
const totalPriceSpan = document.getElementById('totalPrice');

checkboxes.forEach(box => {
  box.addEventListener('change', calculateTotal);
});

function calculateTotal(){
  let total = 0;
  checkboxes.forEach(box => {
    if(box.checked){
      total += parseInt(box.dataset.price);
    }
  });
  totalPriceSpan.textContent = total;
}

// Optional confirmation popup
document.getElementById('orderForm').addEventListener('submit', function(e){
  alert('Thank you! Your order has been placed successfully.');
});