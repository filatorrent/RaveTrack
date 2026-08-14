// ADD-EVENT-BTN - otevření formuláře pro přidání single eventu do seznamu
addEventBtn.addEventListener("click", () => {
  UI.openModal(modalAddEvent);
});

// MODAL/EDIT EDIT BTN
eventList.addEventListener("click", (e) => {
  
  if (e.target.classList.contains("edit-btn")) {

    currentEditLi = e.target.closest("li");

    UI.openModal(modalEditEvent);
    UI.fillEditFormFromLi(currentEditLi);

    editForm.dataset.id = currentEditLi.dataset.id; // ← přidáno
  }
});

// Close modal
cancelEditModal.addEventListener("click", () => {
  UI.closeAllModals(modalAddEvent, modalEditEvent);
});

closeEditModal.addEventListener("click", () => {
  UI.closeAllModals(modalAddEvent, modalEditEvent);
});

cancelAddModal.addEventListener("click", () => {
  UI.closeAllModals(modalAddEvent, modalEditEvent);
});

closeAddModal.addEventListener("click", () => {
  UI.closeAllModals(modalAddEvent, modalEditEvent);
});

addEventListener("keydown", function (e) {
  if (e.key === "Escape") {
    UI.closeAllModals(modalAddEvent, modalEditEvent);
  }
});

