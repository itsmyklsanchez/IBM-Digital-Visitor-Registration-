document.getElementById('printBtn').addEventListener('click', function () {
    var printWindow = window.open('', '', 'width=800,height=600');

    // Write the HTML content to the print window
    printWindow.document.write('<html><head><title>Print Page</title><style>');

    // Add necessary styles for the print version
    printWindow.document.write(`
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        th, td { padding: 4px 6px; text-align: left; border: 1px solid #ddd; }
        h3 { text-align: center; }
        .date-range { font-weight: bold; margin-bottom: 10px; font-size: 14px; }
    `);

    printWindow.document.write('</style></head><body>');

    // Add date range if available
    var dateRange = '';
    var minDate = document.getElementById("minDate") ? document.getElementById("minDate").value : '';
    var maxDate = document.getElementById("maxDate") ? document.getElementById("maxDate").value : '';

    if (minDate && maxDate) {
        dateRange = 'Date Range: ' + minDate + ' to ' + maxDate;
    } else if (minDate) {
        dateRange = 'Start Date: ' + minDate;
    } else if (maxDate) {
        dateRange = 'End Date: ' + maxDate;
    }

    // Write the date range to the print window if present
    if (dateRange) {
        printWindow.document.write('<div class="date-range">' + dateRange + '</div>');
    }

    // Extract the table content
    const tableContent = document.querySelector('.table').outerHTML;
    printWindow.document.write(tableContent);

    // Close the body and html tags
    printWindow.document.write('</body></html>');
    printWindow.document.close();

    // Wait for the content to load and trigger the print dialog
    printWindow.onload = function () {
        printWindow.print(); // Open the print dialog

        // Close the window after printing
        printWindow.close();
    };

    // Add event listener to close the print window when clicking outside of it
    printWindow.addEventListener('click', function(event) {
        if (event.target === printWindow.document.body) {
            printWindow.close(); // Close if click is outside the content area
        }
    });
});
