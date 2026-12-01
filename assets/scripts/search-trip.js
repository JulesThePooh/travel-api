//assets/scripts/search-trip.js

//recup mon input
const input = document.querySelector('[data-input-search-trip]');

//recup ma liste
const list = document.querySelector('[data-trip-list]');

// ajout d'un listener au input
input.addEventListener('input', () => {
    searchTrip();
});

async function searchTrip() {
    list.innerHTML = '';
    if(input.value.trim() !== ''){
        const response = await fetch('/ajax/search_trip', {
            method: 'POST',
            body: JSON.stringify({ search: input.value })
        });
        const data = await response.json();


        data.trips.forEach((trip) => {
            //<li></li>
            let li = document.createElement('li');

            //<li>MON TRIP TITLE</li>
            li.innerHTML = trip.title;

            //ensuite dans mon ul => y mettre le li généré
            list.appendChild(li);
        });
    }
}
