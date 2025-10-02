document.querySelector('form[action="logout.php"]').addEventListener('submit', function(e) { //add event listener to logout form
    e.preventDefault(); //prevent default
    
    if (confirm('Are you sure you want to logout?')) { //if confirm is true
        // Show loading overlay
        const overlay = document.getElementById('logoutOverlay'); //get logout overlay
        overlay.style.display = 'flex'; //set display to flex

        // Submit form after delay
        setTimeout(() => { //set timeout
            this.submit(); //submit form
        }, 1500); //1500ms
    }
});