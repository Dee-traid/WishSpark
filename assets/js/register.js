document.querySelector('#registration-form').addEventListener('submit', async (event) => {
  event.preventDefault();

  const form = new FormData(event.currentTarget);
  const response = await fetch('/api/register', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(Object.fromEntries(form)),
  });

  const result = await response.json();
  document.querySelector('#result').textContent =
    response.ok ? result.message : JSON.stringify(result.errors ?? result.error);
});