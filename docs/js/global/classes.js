/* INSTANCE METHODS LIST:
renderer.render(events);
renderer.createEventHTML({ title, genre, location, country, date, rating })
renderer.createEventHTML(rating);
renderer.applyGenreColors();
EventStats.getAverageRating(events);
EventStats.getBestRatedGenre(events);
EventStats.countBy(events, key);
EventStats.getMostVisitedLocation(events);
EventStats.getRatingDistribution(events);
EventStats.getEventsPerMonth(events);
EventStats.getBestMonth(events);
EventStats.renderPieChart(canvasId, dataObject);
EventStats.clearStats();
EventStats.parseEventDate(dateString);
UI.openModal(modal);
UI.closeAllModals(...modals);
UI.getEventData(prefix);
UI.fillEditFormFromLi(li);*/

async function deleteEvent(id) {
  try {
    const response = await fetch("api/delete_event.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: "id=" + encodeURIComponent(id),
    });

    const result = await response.text();

    if (result.trim() === "OK") {
      // znovu načti a překresli seznam
      const events = userEvents;
      renderer.refreshUI(events);
    } else {
      alert("Chyba při mazání: " + result);
    }
  } catch (err) {
    console.error(err);
    alert("Chyba sítě při mazání.");
  }
}

// async function editEvent(id) {
//   try {
//     const response = await fetch("api/update_event.php", {
//       method: "POST",
//       headers: { "Content-Type": "application/x-www-form-urlencoded" },
//       body: "id=" + encodeURIComponent(id),
//     });

//     const result = await response.text();
//     editForm.dataset.id = id; // zapamatujeme si id na formuláři

//     console.log(result);
//   } catch (err) {
//     console.error(err);
//     alert("Chyba sítě při načítání eventu.");
//   }
// }

class EventRenderer {
  constructor(eventListEl) {
    this.eventList = eventListEl;
    this.rootStyles = getComputedStyle(document.documentElement);

    this.genreColorMap = [
      { match: ["drum and bass", "drum&bass"], color: "--genre-color-dnb" },
      { match: ["hard techno"], color: "--genre-color-hardtechno" },
      { match: ["techno"], color: "--genre-color-techno" },
      { match: ["hardcore"], color: "--genre-color-hardcore" },
      { match: ["house"], color: "--genre-color-house" },
      { match: ["dubstep"], color: "--genre-color-dubstep" },
      { match: ["rap"], color: "--genre-color-rap" },
      { match: ["tekkno"], color: "--genre-color-tekkno" },
    ];
  }

  refreshUI(events) {
    this.render(events);
    this.renderStats(events);
  }

  renderStats(events) {
    const hasEvents = Array.isArray(events) && events.length > 0;

    if (!hasEvents) {
      EventStats.clearStats();
      section2Container.style.display = "none";
      return;
    }

    section2Container.style.display = "flex";

    // --- Collect data ---
    const totalEvents = events.length;
    const averageRating = EventStats.getAverageRating(events);
    const [mostVisitedCity, visitCount] =
      EventStats.getMostVisitedLocation(events);
    const bestGenre = EventStats.getBestRatedGenre(events);
    const bestMonth = EventStats.getBestMonth(events);
    const resultRatingDist = EventStats.getRatingDistribution(events);
    const resultCountryDist = EventStats.getCountryDistribution(events);

    // --- Update stat labels ---
    statsTotalEventsLabel.textContent = "events attended";
    statsOverallRatingLabel.textContent = "overall rating";
    statsBestRatedGenreLabel.textContent = "highest avg rating";

    // --- Update stat values ---
    statsTotalEvents.textContent = totalEvents;
    statsOverallRating.textContent = averageRating;
    statsMostVisitedCity.textContent = mostVisitedCity;
    statsMostVisitedCityCount.textContent = `${visitCount} visits`;
    statsBestRatedGenre.textContent = bestGenre;

    // --- Best month ---
    const months = [
      "January",
      "February",
      "March",
      "April",
      "May",
      "June",
      "July",
      "August",
      "September",
      "October",
      "November",
      "December",
    ];

    statsBestMonth.textContent = months[Number(bestMonth.month) - 1];
    statsBestMonthAvg.textContent = bestMonth.avg;

    // --- Charts & distributions ---
    EventStats.updateRatingDistribution(resultRatingDist);
    EventStats.renderCountryDistribution(resultCountryDist);

    const genreCount = events.reduce((acc, event) => {
      acc[event.genre] = (acc[event.genre] || 0) + 1;
      return acc;
    }, {});

    statsGenreLegend.innerHTML = Object.entries(genreCount)
      .map(([genre, count]) => `<li>${genre} ${count}</li>`)
      .join("");

    EventStats.renderPieChart("genrePie", genreCount);

    // --- Rave title ---
    const titles = [
      "Rave Rookie",
      "Beat Initiate",
      "Bass Apprentice",
      "Rhythm Explorer",
      "Dancefloor Rider",
      "Neon Specialist",
      "Bass Commander",
      "Rave Elite",
      "Sound Legend",
      "Ultimate Rave God",
    ];

    const titleIndex = Math.min(Math.floor(totalEvents / 5), titles.length - 1);
    statsRaveTitle.textContent = titles[titleIndex];
  }

  render(events) {
    this.eventList.innerHTML = "";

    if (!events || events.length === 0) {
      this.eventList.innerHTML =
        "<li id='noEventTag'><p>No events to display</p></li>";
      return;
    }

    events.forEach((event, index) => {
  const li = document.createElement("li");
  li.dataset.index = index;
  li.dataset.id = event.id; // ← musí tu být
  li.innerHTML = this.createEventHTML(event);
  this.eventList.appendChild(li);
});

    this.applyGenreColors();
  }

createEventHTML({ id, title, genre, location, country, date, rating }) {
  return `
    <div class="event-info">
      <span class="event-title">${title}</span>
      <div class="event-tags">
        <span class="tag genre">${genre}</span>
        <span class="tag location">${location}</span>
        <span class="tag country">${country}</span>
        <span class="tag date">${date}</span>
        <span class="tag rating">${this.renderStars(rating)}</span>
      </div>
    </div>
    <div class="actions">
      <button class="edit-btn">Edit</button>
      <button class="delete-btn" onclick="deleteEvent(${id})">✕</button>
    </div>
  `;
}

  renderStars(rating) {
    return "⭐".repeat(rating);
  }

  applyGenreColors() {
    const genreTags = this.eventList.querySelectorAll(".tag.genre");

    genreTags.forEach((tag) => {
      const genre = tag.textContent.trim().toLowerCase();

      const found = this.genreColorMap.find((item) =>
        item.match.some((keyword) => genre.includes(keyword)),
      );

      const colorVar = found?.color || "--genre-color-unknown";
      tag.style.backgroundColor = this.rootStyles.getPropertyValue(colorVar);
    });
  }
}

class EventStats {
  static getAverageRating(events) {
    const rated = events.filter((e) => e.rating > 0);
    const sum = rated.reduce((acc, e) => acc + e.rating, 0);
    return rated.length ? (sum / rated.length).toFixed(1) : "0.0";
  }

  static getBestRatedGenre(events) {
    if (!events.length) return null;

    const genres = {};

    // Celkový průměr všech eventů
    const globalAverage =
      events.reduce((sum, e) => sum + Number(e.rating || 0), 0) / events.length;

    const m = 3;

    events.forEach((e) => {
      const rating = Number(e.rating);
      if (!rating) return;

      if (!genres[e.genre]) {
        genres[e.genre] = { sum: 0, count: 0 };
      }

      genres[e.genre].sum += rating;
      genres[e.genre].count++;
    });

    let bestGenre = null;
    let bestScore = 0;

    for (const genre in genres) {
      const { sum, count } = genres[genre];
      const avg = sum / count;

      // Vážené skóre (IMDB styl)
      const score =
        (count / (count + m)) * avg + (m / (count + m)) * globalAverage;

      if (score > bestScore) {
        bestScore = score;
        bestGenre = genre;
      }
    }

    return bestGenre;
  }

  static countBy(events, key) {
    return events.reduce((acc, e) => {
      acc[e[key]] = (acc[e[key]] || 0) + 1;
      return acc;
    }, {});
  }

  static getMostVisitedLocation(events) {
    const cities = this.countBy(events, "location");

    return Object.entries(cities).sort((a, b) => b[1] - a[1])[0];
  }

  static getRatingDistribution(events) {
    const dist = { 1: 0, 2: 0, 3: 0, 4: 0, 5: 0 };

    events.forEach((e) => {
      if (e.rating > 0) dist[e.rating]++;
    });

    return dist;
  }

  static updateRatingDistribution(distribution) {
    const statsList = document.getElementById("stats-rating-list");
    const items = statsList.querySelectorAll("li");

    items.forEach((li) => {
      const rating = li.dataset.rating;
      const span = li.querySelector("[data-rating-count]");
      span.textContent = distribution[rating] ?? 0;
    });
  }

  static getCountryDistribution(events) {
    const countries = {};

    events.forEach((event) => {
      const country = event.country;
      if (!country) return;

      countries[country] = (countries[country] || 0) + 1;
    });

    return countries;
  }

  static renderCountryDistribution(distribution) {
    const list = document.getElementById("stats-country-list");

    list.innerHTML = "";

    Object.entries(distribution).forEach(([country, count]) => {
      const li = document.createElement("li");
      li.textContent = `${country} — ${count}`;

      list.appendChild(li);
    });
  }

  static getEventsPerMonth(events) {
    const months = {};

    events.forEach((e) => {
      const month = e.date.split(".")[1];
      months[month] = (months[month] || 0) + 1;
    });

    return months;
  }

  static getBestMonth(events) {
    const months = {};

    events.forEach((e) => {
      const m = e.date.split(".")[1];
      if (!months[m]) months[m] = { sum: 0, count: 0 };
      months[m].sum += e.rating;
      months[m].count++;
    });

    let best = null;
    let bestAvg = 0;

    for (const m in months) {
      const avg = months[m].sum / months[m].count;
      if (avg > bestAvg) {
        bestAvg = avg;
        best = m;
      }
    }

    return { month: best, avg: bestAvg.toFixed(1) };
  }

  static clearStats() {
    const elements = [
      statsTotalEvents,
      statsOverallRating,
      statsMostVisitedCity,
      statsMostVisitedCityCount,
      statsBestRatedGenre,
      statsBestRatedGenreLabel,
      statsOverallRatingLabel,
      statsTotalEventsLabel,
    ];

    elements.forEach((el) => (el.textContent = ""));
  }

  static renderPieChart(canvasId, dataObject) {
    const ctx = document.getElementById(canvasId);

    if (genrePieChart) {
      genrePieChart.destroy();
    }

    genrePieChart = new Chart(ctx, {
      type: "pie",
      data: {
        labels: Object.keys(dataObject),
        datasets: [
          {
            data: Object.values(dataObject),
          },
        ],
      },
    });

    return genrePieChart;
  }

  static parseEventDate(dateString) {
    const [day, month, year] = dateString.split(".");

    return {
      day: Number(day),
      month: Number(month) - 1, // JS month index
      year: Number(year),
    };
  }

  static getAvailableYears(events) {
    const years = new Set();

    events.forEach((event) => {
      const { year } = this.parseEventDate(event.date);
      years.add(year);
    });

    return Array.from(years).sort((a, b) => a - b);
  }

  static getMonthlyEventCount(events, selectedYear) {
    const months = Array(12).fill(0);

    events.forEach((event) => {
      const { month, year } = this.parseEventDate(event.date);

      if (year === Number(selectedYear)) {
        months[month]++;
      }
    });

    return months;
  }
}

class UI {
  static openModal(modal) {
    modal.style.display = "flex";
  }

  static closeAllModals(...modals) {
    modals.forEach((m) => (m.style.display = "none"));
  }

  static getEventData(prefix) {
    return {
      title: document.getElementById(`${prefix}-title`).value,
      genre: document.getElementById(`${prefix}-genre`).value,
      location: document.getElementById(`${prefix}-location`).value,
      country: document.getElementById(`${prefix}-country`).value,
      date: document.getElementById(`${prefix}-date`).value,
      rating: +document.getElementById(`${prefix}-rating`).value,
    };
  }

static fillEditFormFromLi(li) {
  document.getElementById("edit-title").value =
    li.querySelector(".event-title")?.textContent.trim() || "";

  document.getElementById("edit-genre").value =
    li.querySelector(".tag.genre")?.textContent.trim() || "";

  document.getElementById("edit-location").value =
    li.querySelector(".tag.location")?.textContent.trim() || "";

  document.getElementById("edit-country").value =
    li.querySelector(".tag.country")?.textContent.trim() || "";

  const dateText = li.querySelector(".tag.date")?.textContent.trim() || "";

  document.getElementById("edit-date").value = dateText;

  const ratingText = li.querySelector(".tag.rating")?.textContent.trim() || "";
  document.getElementById("edit-rating").value =
    (ratingText.match(/⭐/g) || []).length;
}
}
