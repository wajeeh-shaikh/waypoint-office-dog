let allDogs = [];
let filteredDogs = [];

function parseBirthDate(dateString) {
  if (!dateString) return null;
  if (dateString.includes('.')) {
    const [day, month, year] = dateString.split('.').map(Number);
    return dayjs(new Date(year, month - 1, day));
  }
  return dayjs(dateString);
}

function calculateAge(birthDate) {
  const parsed = parseBirthDate(birthDate);
  return parsed ? dayjs().diff(parsed, 'year') : null;
}

function sortDogsByAge(dogsArray) {
  return [...dogsArray].sort((a, b) => {
    const aDate = parseBirthDate(a.birthDate);
    const bDate = parseBirthDate(b.birthDate);
    if (!aDate) return 1;
    if (!bDate) return -1;
    return aDate.diff(bDate);
  });
}

function createEl(tag, opts = {}) {
  const el = document.createElement(tag);
  if (opts.className) el.className = opts.className;
  if (opts.text) el.textContent = opts.text;
  if (opts.html) el.innerHTML = opts.html;
  if (opts.attrs) {
    Object.entries(opts.attrs).forEach(([key, value]) => {
      if (value != null) el.setAttribute(key, value);
    });
  }
  return el;
}

function createDogCard(dog) {
  const age = calculateAge(dog.birthDate);
  const formattedDate = parseBirthDate(dog.birthDate)?.format('MMMM D, YYYY') || '';

  const card = createEl('div', { className: 'dog-card fade-in' });
  card.dataset.birthdate = dog.birthDate || '';

  const imgWrapper = createEl('div', { className: 'relative overflow-hidden' });
  imgWrapper.appendChild(createEl('img', { className: 'dog-card-image', attrs: { src: dog.picture || '', alt: dog.name || '' } }));
  card.appendChild(imgWrapper);

  const content = createEl('div', { className: 'dog-card-content' });
  content.appendChild(createEl('h3', { className: 'dog-name', text: dog.name || '' }));

  const addInfo = (icon, label, value) => {
    const item = createEl('div', { className: 'info-item' });
    item.appendChild(createEl('span', { className: 'info-icon', text: icon }));
    const inner = createEl('div');
    inner.appendChild(createEl('span', { className: 'info-label', text: `${label}:` }));
    inner.appendChild(createEl('span', { text: ` ${value}` }));
    item.appendChild(inner);
    return item;
  };

  content.appendChild(addInfo('🐕', 'Breed', dog.breed || ''));
  content.appendChild(addInfo('🎂', 'Born', `${formattedDate} (${age ?? '-'} years)`));
  content.appendChild(addInfo('👤', 'Owner', dog.ownerName || ''));
  content.appendChild(addInfo('🍖', 'Favorite Food', dog.favoriteFood || ''));
  content.appendChild(addInfo('🎾', 'Favorite Toy', dog.favoriteToy || ''));

  const allergyBadge = createEl('div', { className: 'allergy-badge hidden' });
  if (dog.foodAllergies) {
    allergyBadge.textContent = `⚠️ Allergies: ${dog.foodAllergies}`;
    allergyBadge.classList.remove('hidden');
  }
  content.appendChild(allergyBadge);

  card.appendChild(content);
  return card;
}

function displayDogs(dogsToDisplay) {
  const grid = document.getElementById('dogs-grid');
  const emptyState = document.getElementById('empty-state');

  if (dogsToDisplay.length === 0) {
    grid.classList.add('hidden');
    emptyState.classList.remove('hidden');
  } else {
    grid.classList.remove('hidden');
    emptyState.classList.add('hidden');

    grid.innerHTML = '';
    dogsToDisplay.forEach((dog, index) => {
      const card = createDogCard(dog);
      card.style.animationDelay = `${index * 0.05}s`;
      grid.appendChild(card);
    });
  }
}

function populateBreedFilter(dogsList) {
  const breedFilter = document.getElementById('breed-filter');
  const breeds = [...new Set(dogsList.map(dog => dog.breed))].sort();

  breeds.forEach(breed => {
    const option = document.createElement('option');
    option.value = breed;
    option.textContent = breed;
    breedFilter.appendChild(option);
  });
}

function applyFilters() {
  const searchTerm = document.getElementById('search-input').value.toLowerCase();
  const selectedBreed = document.getElementById('breed-filter').value;
  const allergyOnly = document.getElementById('allergy-filter').checked;

  filteredDogs = allDogs.filter(dog => {
    const matchesSearch = dog.name.toLowerCase().includes(searchTerm);
    const matchesBreed = !selectedBreed || dog.breed === selectedBreed;
    const matchesAllergy = !allergyOnly || dog.foodAllergies;

    return matchesSearch && matchesBreed && matchesAllergy;
  });

  displayDogs(filteredDogs);
}

function initializePage() {
  const dogsGrid = document.getElementById('dogs-grid');
  if (!dogsGrid) return; // Not on the dogs template

  const dogs = (typeof window !== 'undefined' && Array.isArray(window.dogs)) ? window.dogs : [];
  const sortedDogs = sortDogsByAge(dogs);
  if (!sortedDogs.length) {
    displayDogs([]);
    return;
  }

  allDogs = sortedDogs;
  filteredDogs = [...allDogs];

  displayDogs(filteredDogs);
  populateBreedFilter(allDogs);

  document.getElementById('search-input').addEventListener('input', applyFilters);
  document.getElementById('breed-filter').addEventListener('change', applyFilters);
  document.getElementById('allergy-filter').addEventListener('change', applyFilters);
}

document.addEventListener('DOMContentLoaded', initializePage);
