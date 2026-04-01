document.addEventListener("DOMContentLoaded", function () {
  var selectElement = document.querySelector('select[name="IdMaterial"]');
  var insumosDivs = document.querySelectorAll("#Insumos");
  var zincDivs = document.querySelectorAll("#Zinc");
  var cqchDivs = document.querySelectorAll("#CQCH");

  function hideAll() {
    insumosDivs.forEach(function (div) {
      div.style.display = "none";
    });
    zincDivs.forEach(function (div) {
      div.style.display = "none";
    });
    cqchDivs.forEach(function (div) {
      div.style.display = "none";
    });
  }

  function showInsumos() {
    insumosDivs.forEach(function (div) {
      div.style.display = "block";
    });
  }

  function showZinc() {
    zincDivs.forEach(function (div) {
      div.style.display = "block";
    });
  }

  function showCQCH() {
    cqchDivs.forEach(function (div) {
      div.style.display = "block";
    });
  }

  hideAll(); // Ocultar todos los divs al cargar la página

  selectElement.addEventListener("change", function () {
    var selectedValue = this.value;

    hideAll(); // Ocultar todos los divs al cambiar la selección

    if (selectedValue === "20") {
      showZinc();
    } else if (selectedValue >= "21" && selectedValue <= "23") {
      showCQCH();
    } else if (selectedValue >= 1 && selectedValue <= 19) {
      showInsumos();
    }
  });
});
