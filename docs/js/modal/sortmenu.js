// Přepnutí viditelnosti menu
sortToggleBtn.addEventListener('click', (e) => {
e.stopPropagation();
sortContainer.style.display = 
sortContainer.style.display === 'block' ? 'none' : 'block';
});

// Kliknutí mimo menu -> zavři
document.addEventListener('click', (e) => {
if (!sortContainer.contains(e.target) && e.target !== sortToggleBtn) {
sortContainer.style.display = 'none';
}
}); 
// Při změně velikosti okna -> schovej (aby se nepřekrývalo)
window.addEventListener('resize', () => {
sortContainer.style.display = 'none';
});