document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('country');
    const result = document.getElementById('result');
    //const btn = document.getElementById('lookup');

    function search(lookup) {
        const country = encodeURIComponent(input.value.trim());
    
        fetch(`world.php?country=${country}&lookup=${lookup}`)
        .then(response => {
            if (!response.ok) { throw new Error(`HTTP ${response.status}`); }
            return response.text();
        })
        .then(data => {
             result.innerHTML = data; })
        .catch(error => {
            result.textContent = `Lookup failed: ${error.message}`;
        });
    }

    document.getElementById('lookup').addEventListener('click', () => {
        search('countries');
    });
    document.getElementById('lookup-cities').addEventListener('click', () => {
        search('cities');
    });
   });