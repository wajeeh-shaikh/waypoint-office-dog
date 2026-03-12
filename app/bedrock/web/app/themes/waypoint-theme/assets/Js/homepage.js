function parseBirthDate(dateString) {
  if (!dateString) return null;
  // Accept both ISO (YYYY-MM-DD) and localized (DD.MM.YYYY) formats.
  if (dateString.includes('.')) {
    const [day, month, year] = dateString.split('.').map(Number);
    return dayjs(new Date(year, month - 1, day));
  }

  return dayjs(dateString);
}

function getDogs() {
  return (typeof window !== 'undefined' && Array.isArray(window.dogs)) ? window.dogs : [];
}

function getBirthdayDogsThisMonth() {
  const dogs = getDogs();
  const currentMonth = dayjs().month();
  return dogs.filter(dog => {
    const birthDate = parseBirthDate(dog.birthDate);
    return birthDate && birthDate.month() === currentMonth;
  });
}

function calculateAge(birthDate) {
  const parsed = parseBirthDate(birthDate);
  return parsed ? dayjs().diff(parsed, 'year') : null;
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
  const card = createEl('div', { className: 'dog-card fade-in relative' });
  card.dataset.birthdate = dog.birthDate || '';

  const badge = createEl('div', { className: 'birthday-badge hidden', text: '🎂 Birthday!' });
  card.appendChild(badge);

  const imgWrapper = createEl('div', { className: 'relative overflow-hidden' });
  const img = createEl('img', { className: 'dog-card-image', attrs: { src: dog.picture || '', alt: dog.name || '' } });
  imgWrapper.appendChild(img);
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
  content.appendChild(addInfo('🎂', 'Age', age !== null ? `${age} years old` : '-'));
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

  const birthDate = parseBirthDate(dog.birthDate);
  if (birthDate && birthDate.month() === dayjs().month()) {
    badge.classList.remove('hidden');
  }

  return card;
}

function displayBirthdayDogs() {
  const grid = document.getElementById('birthday-grid');
  if (!grid) return; // Not on the homepage template

  const birthdayDogs = getBirthdayDogsThisMonth();
  const emptyState = document.getElementById('empty-state');
  const currentMonthElement = document.getElementById('current-month');
  const birthdayCountElement = document.getElementById('birthday-count');

  const currentMonthName = dayjs().format('MMMM YYYY');
  currentMonthElement.textContent = currentMonthName;

  if (birthdayDogs.length === 0) {
    grid.classList.add('hidden');
    emptyState.classList.remove('hidden');
    birthdayCountElement.textContent = 'No birthdays to celebrate this month';
  } else {
    grid.classList.remove('hidden');
    emptyState.classList.add('hidden');

    const dogText = birthdayDogs.length === 1 ? 'dog' : 'dogs';
    birthdayCountElement.textContent = `Celebrating ${birthdayDogs.length} ${dogText} this month!`;

    grid.innerHTML = '';
    birthdayDogs.forEach((dog, index) => {
      const card = createDogCard(dog);
      card.style.animationDelay = `${index * 0.1}s`;
      grid.appendChild(card);
    });
  }
}

document.addEventListener('DOMContentLoaded', displayBirthdayDogs);
