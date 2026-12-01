//assets/scripts/randomDestination.js

//je récupère mon button
const button = document.querySelector('[data-btn-destination]');

// je récup mon paragraphe
const para = document.querySelector('[data-p-destination]');

if (button !== null) {
    button.addEventListener('click', () => {
        getRandomDestination();
    });
}

async function getRandomDestination() {
    const response = await fetch('/ajax/random_destination');
    const data = await response.json();
    para.innerHTML = "Destination : " + data.data;
}
