

$(function () {
 
    var $tbody = $("#membersBody");
 
    // Modèle de ligne, copié une fois au chargement
    var $template = $tbody.find("tr:first").clone();
 
 function cellValue($row, col) {
        var $field = $row.children("td").eq(col).find("input, select");
        if ($field.is("select")) {
            return $field.find("option:selected").text();
        }
        return $field.val();
    }
// ---------- Ajout d'une ligne ----------
    $("#addRowBtn").on("click", function () {
        $(".col-search").val("");          // on vide les recherches pour voir la nouvelle ligne
 
        var $row = $template.clone();
        $row.find("input").val("");
        $row.find("select").prop("selectedIndex", 0);
 
        $tbody.append($row);
         $row.find("input").first().focus();
   });
   // la recherche par colonne
  $(".col-search").on("input", function () {
        $tbody.find("tr").each(function () {
            var $row = $(this);
            var match = true;

            $(".col-search").each(function () {
                var term = this.value.toLowerCase().trim();
                var col = $(this).data("col");

                if (term && !cellValue($row, col).toLowerCase().startsWith(term) ) {
                    match = false;
                    return false;      
                }
            });

            $row.toggle(match);        // show if match, hide otherwise
        });
            });

            // Tri par colonne
            var sortState = { col: null, asc: true };
            $("th.sortable").on("click", function () {
                var col = $(this).data("col");
                var asc = (sortState.col === col) ? !sortState.asc : true;//deux click sur meme colonnne le tri devient descendant
                sortState = { col: col, asc: asc };

                var rows = $tbody.find("tr").get();

    rows.sort(function (a, b) {
        var x = cellValue($(a), col).toLowerCase();
        var y = cellValue($(b), col).toLowerCase();
        return asc ? x.localeCompare(y) : y.localeCompare(x);
    });

    $.each(rows, function (i, row) {
        $tbody.append(row);
    });

    $("th.sortable").removeClass("asc desc");
    $(this).addClass(asc ? "asc" : "desc");  

   });

   });
/*document.addEventListener("DOMContentLoaded", function () {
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
});*/