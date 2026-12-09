async function graphData(param) {
  const csrfToken = $('meta[name="csrf-token"]').attr('content');
  const url = '/admin/report/graph-data';

  const parameters = {
    graph: param
  };

  $.ajax({
    url: url,
    headers: { 'X-XSRF-TOKEN': csrfToken },
    beforeSend: function (xhr) {
      xhr.setRequestHeader('X-CSRF-Token', csrfToken);
    },
    type: "POST",
    data: parameters,
    success: function (getData) {


    }

  });

}
const renderChart = () => {
  const chartData = graphData('product');
  var chart = new CanvasJS.Chart("chartContainer", {
    animationEnabled: true,
    theme: "light2", //"light1", "dark1", "dark2"
    title: {
      text: "Division of Products Sold in 2nd Quarter"
    },
    axisY: {
      interval: 10,
      suffix: "%"
    },
    toolTip: {
      shared: true
    },
    data: [{
      type: "stackedBar100",
      toolTipContent: "{label}<br><b>{name}:</b> {y} (#percent%)",
      showInLegend: true,
      name: "April",
      dataPoints: chartData.set1
    },
    {
      type: "stackedBar100",
      toolTipContent: "{label}<br><b>{name}:</b> {y} (#percent%)",
      showInLegend: true,
      name: "May",
      dataPoints: chartData.set2
    },
    {
      type: "stackedBar100",
      toolTipContent: "{label}<br><b>{name}:</b> {y} (#percent%)",
      showInLegend: true,
      name: "June",
      dataPoints: chartData.set3
    }]
  });
  chart.render();

}
window.onload = function () {
  // renderChart();
}