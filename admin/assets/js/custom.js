let deleteBtns = document.querySelectorAll(".delete_btn");
deleteBtns.forEach(function (btn) {
    btn.addEventListener('click' , function (e) {
        e.preventDefault();
        let id = btn.getAttribute('data-id');
        let actionName = btn.getAttribute('data-action');
        let confirmed = confirm("Rostdan ham o'chirmoqchimisiz");
        if (confirmed){
            window.location.href = "?acontroller=" + actionName + "&id=" + id
        }
    })
})

let success_alert = document.querySelector('.success_alert');
if (success_alert){
    setTimeout(function() {
        // bu yerda 2 sekunddan keyin bajariladigan kod bo‘ladi
        success_alert.style.display = "none"; // masalan, alertni yashirish
    }, 2000); // 2000 ms = 2 sekund
}

let errors_alert = document.querySelector('.errors_alert');
if (errors_alert){
    setTimeout(function() {
        // bu yerda 2 sekunddan keyin bajariladigan kod bo‘ladi
        errors_alert.style.display = "none"; // masalan, alertni yashirish
    }, 2000); // 2000 ms = 2 sekund
}


