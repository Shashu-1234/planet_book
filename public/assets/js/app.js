document.addEventListener('DOMContentLoaded', () => {
  const chart = document.querySelector('#adminChart');
  if (!chart || typeof Chart === 'undefined') return;
  const books = JSON.parse(chart.dataset.books || '[]');
  const authors = JSON.parse(chart.dataset.authors || '[]');
  new Chart(chart, {
    type: 'bar',
    data: {
      labels: [...books.map(item => item.title), ...authors.map(item => item.name)],
      datasets: [{ label: 'Popularity', data: [...books.map(item => item.sales), ...authors.map(item => item.followers)], backgroundColor: ['#2764d8', '#15936f', '#f2b84b', '#ff6b5f', '#6f42c1', '#20c997'] }]
    },
    options: { responsive: true, plugins: { legend: { display: false } } }
  });
});
