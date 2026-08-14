// ========== ADD EVENT ==========

eventForm.addEventListener("submit", async (e) => {
  e.preventDefault();

  const formData = new FormData(eventForm);

  try {
    const response = await fetch("api/create_event.php", {
      method: "POST",
      body: formData,
    });

    const newEvent = await response.json();

    if (newEvent.error) {
      alert("Chyba při vytváření eventu: " + newEvent.error);
      return;
    }

    userEvents.push(newEvent);
    renderer.refreshUI(userEvents);

    eventForm.reset();
    modalAddEvent.style.display = "none";
  } catch (err) {
    console.error(err);
    alert("Chyba sítě při vytváření eventu.");
  }
});

// ========== EDIT & DELETE EVENT DELEGATION ==========
eventList.addEventListener("click", (e) => {
  const li = e.target.closest("li");
  const index = Number(li.dataset.index); // jeden index pro edit i delete

  if (!li || li.id === "noEventTag") return;

  // ===== EDIT =====
if (e.target.classList.contains("edit-btn")) {
  const data = userEvents[index];
  if (!data) return;

  editForm.dataset.index = index;
  editForm.dataset.id = li.dataset.id; // ← nové
  openModal = true;

  return;
}

  // ===== DELETE =====
  if (e.target.classList.contains("delete-btn")) {
    userEvents.splice(index, 1);
    renderer.refreshUI(userEvents);

    return;
  }
});

// ========== EDIT FORM SUBMIT ==========
editForm.addEventListener("submit", async (e) => {
  e.preventDefault();

  const id = editForm.dataset.id;
  const data = UI.getEventData("edit");

  try {
    const response = await fetch("api/update_event.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: new URLSearchParams({
        id: id,
        title: data.title,
        genre: data.genre,
        location: data.location,
        country: data.country,
        date: data.date,
        rating: data.rating,
      }),
    });

    const result = await response.text();

    if (result.trim() === "OK") {
      const index = userEvents.findIndex((e) => e.id == id);
      if (index !== -1) {
        userEvents[index] = { ...data, id: Number(id) };
      }
      renderer.refreshUI(userEvents);

      modalEditEvent.style.display = "none";
    } else {
      alert("Chyba při ukládání: " + result);
    }
  } catch (err) {
    console.error(err);
    alert("Chyba sítě při ukládání.");
  }
});

// ========== INITIALIZE ==========
renderer.refreshUI(userEvents);
