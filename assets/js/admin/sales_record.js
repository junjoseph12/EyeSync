// Flatpickr Date Picker
        flatpickr("#start_date", { 
          dateFormat: "Y-m-d",
          allowInput: true
        });
        flatpickr("#end_date", { 
          dateFormat: "Y-m-d",
          allowInput: true
        });

        function exportCSV() {
          const table = document.querySelector("table");
          const rows = Array.from(table.querySelectorAll("tr"));
          const csv = rows.map(row => Array.from(row.children).map(cell => `"${cell.textContent.trim()}"`).join(",")).join("\n");
          const blob = new Blob([csv], { type: "text/csv;charset=utf-8;" });
          const link = document.createElement("a");
          link.href = URL.createObjectURL(blob);

          const today = new Date();
          const dateString = today.toISOString().split('T')[0];
          link.download = `payment_records_${dateString}.csv`;
          link.click();
        }

        function exportPDF() {
          const { jsPDF } = window.jspdf;
          const doc = new jsPDF({ orientation: "landscape" });

          const table = document.querySelector("table");
          let headers = [];
          let rows = [];

          // Extract headers
          table.querySelectorAll("thead tr th").forEach(th => {
            headers.push(th.innerText.trim());
          });

          // Extract rows and clean data
          table.querySelectorAll("tbody tr").forEach(tr => {
            let row = [];
            tr.querySelectorAll("td").forEach(td => {
              // Replace ₱ with PHP or remove it
              let text = td.innerText.trim().replace(/₱/g, 'PHP ');
              row.push(text);
            });
            rows.push(row);
          });

          // Add title and date
          doc.setFontSize(16);
          doc.text("EyeSync - Payment Records", 14, 15);
          doc.setFontSize(10);
          doc.text(`Generated on: ${new Date().toLocaleString()}`, 14, 22);

          // Add to PDF
          doc.autoTable({
            head: [headers],
            body: rows,
            startY: 30,
            styles: { 
              fontSize: 8,
              cellPadding: 2,
              overflow: 'linebreak'
            },
            margin: { top: 10, left: 10, right: 10 },
            theme: 'grid',
            headStyles: {
              fillColor: [74, 124, 89], // #4a7c59
              textColor: 255, // white
              fontStyle: 'bold'
            }
          });

          const today = new Date();
          const dateString = today.toISOString().split('T')[0];
          doc.save(`payment_records_${dateString}.pdf`);
        }

        document.addEventListener("DOMContentLoaded", function () {
          const alertData = sessionStorage.getItem('alert');
          if (alertData) {
            const alert = JSON.parse(alertData);
            Swal.fire({
              icon: alert.status,
              title: alert.title,
              text: alert.message,
              confirmButtonColor: '#4a7c59'
            });
            sessionStorage.removeItem('alert');
          }
        });