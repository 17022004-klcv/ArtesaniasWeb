<canvas id="myChart" style="width: 1%; height: 1%"></canvas>

<!-- Incluye Chart.js desde un CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const xValues = ["Italy", "France", "Spain", "USA", "Argentina"];
const yValues = [8, 3, 4, 2, 6];
const barColors = ["red", "green","blue","orange","brown"];

new Chart(document.getElementById("myChart"), {
  type: "bar",
  data: {
    labels: xValues,
    datasets: [{
      label: "Producción de vino",
      backgroundColor: barColors,
      data: yValues
    }]
  },
  options: {
    plugins: {
      legend: {
        display: false
      },
      title: {
        display: true,
        text: "World Wine Production 2018"
      }
    },
    scales: {
      y: {
        beginAtZero: true
      }
    }
  }
});
</script>
