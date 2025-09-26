// SHOW LATEST IMAGES & LOAD THE SPORTS IMAGES WHEN THE WEBSITE FIRST LOAD //
function showImages(category) 
{
    document.querySelectorAll('.collection-category').forEach(item => item.classList.add('d-none'));
    document.getElementById(category + '-images').classList.remove('d-none');
}

window.onload = function() 
{
    showImages('sports');
};
// END NG SHOW LATEST IMAGES //


// START FAQ //
function toggleAnswer(faq) 
{
  const answer = faq.nextElementSibling;
  const icon = faq.querySelector('.icon');
  
  if (answer.style.display === 'none' || answer.style.display === '') {
      answer.style.display = 'block';
      icon.textContent = '▲';
  } else {
      answer.style.display = 'none';
      icon.textContent = '▼';
  }
}
// END FAQ //

//VALIDATION SA REGISTRATION//
document.getElementById('registrationForm').addEventListener('submit', function (event) {
    const email = document.getElementById('email').value.trim();
    const confirmEmail = document.getElementById('confirmEmail').value.trim();
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirmPassword').value;

    // Check if emails match
    if (email !== confirmEmail) {
        alert('Emails do not match!');
        event.preventDefault(); // Prevent form submission
        return;
    }

    // Check if passwords match
    if (password !== confirmPassword) {
        alert('Passwords do not match!');
        event.preventDefault(); // Prevent form submission
        return;
    }
    });
