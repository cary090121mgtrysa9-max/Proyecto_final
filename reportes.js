
// Reporte 1: horas por aplicación
new Chart(document.getElementById("graficaGeneral"), {
    type: "bar",
    data: {
        labels: general.map(d => d.nombre_app),
        datasets: [{
            label: "Horas de uso",
            data: general.map(d => Number(d.total))
        }]
    }
});

// Reporte 2: aplicaciones productivas
new Chart(document.getElementById("graficaProductivas"), {
    type: "pie",
    data: {
        labels: productivas.map(d => d.nombre_app),
        datasets: [{
            label: "Horas productivas",
            data: productivas.map(d => Number(d.total))
        }]
    }
});

// Reporte 3: aplicaciones no productivas
new Chart(document.getElementById("graficaNoProductivas"), {
    type: "doughnut",
    data: {
        labels: noProductivas.map(d => d.nombre_app),
        datasets: [{
            label: "Horas no productivas",
            data: noProductivas.map(d => Number(d.total))
        }]
    }
});

// Reporte 4: horas por edades
new Chart(document.getElementById("graficaEdades"), {
    type: "bar",
    data: {
        labels: edades.map(d => d.grupo),
        datasets: [{
            label: "Horas registradas",
            data: edades.map(d => Number(d.total))
        }]
    }
});
