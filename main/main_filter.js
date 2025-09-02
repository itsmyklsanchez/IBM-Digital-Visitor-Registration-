document.addEventListener('DOMContentLoaded', function () {
  const filterBtn = document.getElementById("filterBtn");
  const filterModal = document.getElementById("filterModal");
  const closeFilterModal = filterModal.querySelector(".close");
  const cancelFilterBtn = document.getElementById("cancelFilterBtn");
  const filterForm = document.getElementById("filterForm");

  // Show the filter modal when the Filter button is clicked
  filterBtn.addEventListener("click", function () {
    filterModal.style.display = "flex";
  });

  // Close the filter modal
  closeFilterModal.addEventListener("click", function () {
    filterModal.style.display = "none";
  });

  // Cancel the filter and close the modal
  cancelFilterBtn.addEventListener("click", function () {
    filterModal.style.display = "none";
  });

  // Handle the filter form submission
  filterForm.addEventListener("submit", function (event) {
    event.preventDefault();

    const minDate = document.getElementById("minDate").value;
    const maxDate = document.getElementById("maxDate").value;

    // You can apply the filter by modifying the URL or sending a request to fetch filtered data
    const url = new URL(window.location.href);
    if (minDate) url.searchParams.set('minDate', minDate);
    if (maxDate) url.searchParams.set('maxDate', maxDate);

    window.location.href = url.toString(); // Reload with filter parameters
  });

  // Reset the filter form and reload the page when the reset button is clicked
  document.querySelector('button[type="reset"]').addEventListener('click', function () {
    // Reset the form fields
    filterForm.reset();

    // Remove filter parameters from the URL (minDate and maxDate)
    const url = new URL(window.location.href);
    url.searchParams.delete('minDate');
    url.searchParams.delete('maxDate');

    // Reload the page with the updated URL (without filters)
    window.location.href = url.toString();

    console.log('Form has been reset and page reloaded');
  });
});
