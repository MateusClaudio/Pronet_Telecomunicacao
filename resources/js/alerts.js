const alertSuccess = document.getElementById('alertSuccess');
const alertDanger = document.getElementById('alertDanger');
const alertError = document.getElementById('alertError');

if(alertError) {
    setTimeout(() => {
        alertError.style.transition = 'opacity 0.5s ease';
        alertError.style.opacity = '0';
        setTimeout(() => { alertError.style.display = 'none' }, 500);
    }, 3000);
}

if (alertSuccess) {
    setTimeout(() => {
        alertSuccess.style.transition = 'opacity 0.5s ease';
        alertSuccess.style.opacity = '0';
        setTimeout(() => { alertSuccess.style.display = 'none' }, 500);
    }, 3000);
}

if (alertDanger) {
    setTimeout(() => {
        alertDanger.style.transition = 'opacity 0.5s ease';
        alertDanger.style.opacity = '0';
        setTimeout(() => { alertDanger.style.display = 'none' }, 500);
    }, 3000);
}