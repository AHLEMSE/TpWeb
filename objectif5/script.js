

document.addEventListener("DOMContentLoaded", function () {
    var tbody = document.getElementById("membersBody");
    var addButton = document.getElementById("addRowBtn");

    addButton.addEventListener("click", function () {
     
        var newRow = tbody.rows[0].cloneNode(true);

        // On vide les champs de la copie
        var fields = newRow.querySelectorAll("input, select");
        fields.forEach(function (field) {
            if (field.tagName === "SELECT") {
                field.selectedIndex = 0;
            } else {
                field.value = "";
            }
        });

        tbody.appendChild(newRow);                
        newRow.querySelector("input").focus();      // curseur dans le 1er champ
    });
});