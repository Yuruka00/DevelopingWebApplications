let pimgs = document.querySelectorAll('.participant_card_img');


pimgs.forEach((elem) => {
    elem.addEventListener('click', () => {
        if (window.outerWidth > 768) {
            if (elem.classList.contains("pci_clicked")) {
                elem.classList.remove("pci_clicked");
            }
            else {
                pimgs.forEach((elem1) => {
                    elem1.classList.contains("pci_clicked") ? elem1.classList.remove("pci_clicked") : null;
                })
                elem.classList.add("pci_clicked");
            }
        }


    })
})




// Обработка голосов
function vote(category_id, comp_id) {
    // Получение элемента, на котором было вызвано событие
    element = document.querySelector('.i' + comp_id);
    add_new_vote = 1;

    // Если на этом элементе уже стоит лайк
    if (element.classList.contains("active")) {
        add_new_vote = 0;
    }

    // Убираем активный класс со всех остальных элементов
    numActive = document.querySelectorAll('.active').length;
    if (numActive > 0) {
        document.querySelectorAll('.active').forEach((elem) => {
            elem.classList.remove("active");
            elem.textContent = "Проголосовать";
        })
    }



    // Отправка лайка в базу данных (асинхронная работа с comp-vote.php)
    $.ajax({
        type: "POST",
        url: 'includes/comp-vote.php',
        dataType: 'html',
        data:
        {
            category_id: category_id,
            comp_id: comp_id,
            add_new_vote: add_new_vote
        },
        success: function (response) {
            console.log(response);
            var jsonData = JSON.parse(response);
            // user is logged in successfully in the back-end 
            // let's redirect 
            if (jsonData.success == "1") {
                if (add_new_vote) {
                    element.textContent = "Голос отдан";
                    element.classList.add("active");
                }
                else {
                    element.textContent = "Проголосовать";
                    element.classList.remove("active");
                }






            }
            else {
                alert(jsonData.error);
            }
        }
    });
}
