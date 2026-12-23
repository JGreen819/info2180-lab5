document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('country');
    const result = document.getElementById('result');
    const btn = document.getElementById('lookup');




    btn.addEventListener('click', (event) => {
        event.preventDefault();
        const country = input.value.trim();
        
        fetch(`world.php?country=${encodeURIComponent(country)}`)
        .then(response => {
            if (!response.ok) { throw new Error(`HTTP ${response.status}`); }
            return response.text();
        }) 
        .then(data => {
            result.innerHTML = data;
        })
        .catch(error => {
            result.textContent = `Lookup failed: ${error.message}`;
    
    });

    });
});