// Auth functions
function checkAuth() {
    let user = localStorage.getItem('currentUser');
    if (!user) {
        window.location.href = 'register.html';
    }
}

function logout() {
    localStorage.removeItem('currentUser');
    location.reload();
}

function checkId() {
    let id = document.getElementById('playerId').value.trim();
    if (id) {
        alert("Player ID tekshirildi: " + id);
    } else {
        alert("Player ID kiriting!");
    }
}

function buy(uc) {
    let user = localStorage.getItem('currentUser');
    if (!user) {
        alert("Avval kirishingiz kerak!");
        window.location.href = 'login.html';
        return;
    }
    // Set UC and amount based on UC
    let amount = 0;
    if (uc === 60) amount = 1;
    else if (uc === 325) amount = 5;
    else if (uc === 660) amount = 10;
    else if (uc === 1800) amount = 25;
    localStorage.setItem('uc', uc);
    localStorage.setItem('amount', amount);
    window.location.href = 'payment.html';
}

// Old payment code, but now in payment.html
document.getElementById("confirmBtn").addEventListener("click", function(){
    // ... existing code
});

// Call checkAuth on load
if (document.getElementById('auth')) {
    checkAuth();
}