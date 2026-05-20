document.addEventListener("DOMContentLoaded", function() {
    console.log("Employee Management System Loaded");

    // Add confirmation to all delete buttons
    const deleteLinks = document.querySelectorAll('a.btn-danger, a[href*="delete"]');
    deleteLinks.forEach(link => {
        // Only add if it doesn't already have an onclick handler
        if(!link.hasAttribute('onclick')){
            link.addEventListener('click', function(e) {
                if(!confirm("Are you sure you want to proceed with deletion? This action cannot be undone.")) {
                    e.preventDefault();
                }
            });
        }
    });
});
