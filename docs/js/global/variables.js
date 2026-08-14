// const events = document.querySelector(".events");
const eventList = document.querySelector(".events");

const section2Container = document.querySelector(".section2");

const eventForm = document.getElementById("addEventForm");
const editForm = document.getElementById("editEventModal");

const sortToggleBtn = document.getElementById('sortToggleBtn');
const sortContainer = document.getElementById('sortContainer');
const filterBtn = document.querySelector(".filter-event-btn");

const addEventBtn = document.querySelector(".add-event-btn");
const modalAddEvent = document.getElementById("addEventModal");
const modalEditEvent = document.getElementById("editEventModal");

const closeAddModal = document.getElementById("add-modal-close");
const cancelAddModal = document.getElementById("add-modal-cancel");

const closeEditModal = document.getElementById("edit-modal-close");
const cancelEditModal = document.getElementById("edit-modal-cancel");

const statsTotalEvents = document.getElementById("stats-total-events-value");
const statsMostVisitedCity = document.getElementById("stats-most-city-value");
const statsMostVisitedCityCount = document.getElementById("stats-most-city-count");
const statsOverallRating =  document.getElementById("stats-average-rating-value");
const statsBestRatedGenre =  document.getElementById("stats-best-genre-value");
const statsBestRatedGenreLabel =  document.getElementById("stats-best-genre-label");
const statsOverallRatingLabel =  document.getElementById("stats-average-rating-label");
const statsTotalEventsLabel =  document.getElementById("stats-total-events-label");
const statsBestMonth = document.getElementById("stats-best-month-value");
const statsBestMonthAvg = document.getElementById("stats-best-month-rating");
const statsGenreLegend = document.getElementById("stats-genre-legend");
const statsRaveTitle = document.getElementById("rave-title"); 

const genrePie = document.getElementById("genrePie");

const renderer = new EventRenderer(eventList);

let openModal = "";
let currentEditLi = ""; 
let currentEditIndex = "";
let genrePieChart = "";
let monthChartInstance = "";