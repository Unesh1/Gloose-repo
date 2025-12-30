const bookingForm = document.getElementById('bookingForm');
if (bookingForm) {
    bookingForm.addEventListener('submit', function (e) {
        e.preventDefault();

        const form = this;
        const formData = new FormData(form);
        const messageDiv = document.getElementById('message');
        const submitBtn = form.querySelector('button[type="submit"]');

        // 1. Check Availability
        submitBtn.textContent = "Checking Availability...";
        submitBtn.disabled = true;

        fetch('check_availability.php', {
            method: 'POST',
            body: formData
        })
            .then(res => res.text())
            .then(text => {
                try {
                    return JSON.parse(text);
                } catch (e) {
                    console.error("Availability Check Error:", text);
                    throw new Error("Server Error: " + text.substring(0, 50));
                }
            })
            .then(avData => {
                if (avData.status !== 'available') {
                    throw new Error(avData.message);
                }

                // 2. If available, Proceed to Book (Directly)
                submitBtn.textContent = "Booking...";

                // Add default payment fields for compatibility since we reverted payment
                formData.append('payment_status', 'Pending');
                formData.append('transaction_id', 'N/A');
                formData.append('amount', 0);

                return fetch('book.php', {
                    method: 'POST',
                    body: formData
                });
            })
            .then(res => res.text())
            .then(text => {
                try {
                    return JSON.parse(text);
                } catch (e) {
                    console.error("Booking Error:", text);
                    throw new Error("Server Error: " + text.substring(0, 50));
                }
            })
            .then(data => {
                if (data.status === 'success') {
                    // Hide form and show Big Thank You
                    form.style.display = 'none';
                    const container = document.querySelector('.booking-container');
                    const heading = container.querySelector('h2');
                    if (heading) heading.style.display = 'none'; // Hide "Book an Appointment" heading

                    messageDiv.innerHTML = `
                        <div style="text-align: center; padding: 40px;">
                            <h2 style="color: var(--primary); font-size: 2.5rem; margin-bottom: 20px;">🎉 Booked!</h2>
                            <p style="font-size: 1.5rem; color: #fff; margin-bottom: 20px;">${data.message}</p>
                            <p style="color: #ccc;">A confirmation email has been sent to your address.</p>
                            <a href="index.php" style="display: inline-block; margin-top: 30px; padding: 10px 25px; background: var(--primary); color: var(--dark); border-radius: 30px; font-weight: bold; text-decoration: none;">Return Home</a>
                        </div>
                    `;
                } else {
                    messageDiv.innerHTML = `<span style="color: #ff6b6b; font-weight: bold;">${data.message}</span>`;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                messageDiv.innerHTML = `<span style="color: #ff6b6b;">${error.message}</span>`;
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.textContent = "Confirm Booking";
            });
    });
}

// Scroll effect for header
window.addEventListener('scroll', function () {
    const header = document.querySelector('header');
    if (window.scrollY > 50) {
        header.style.background = 'rgba(26, 26, 26, 0.9)';
    } else {
        header.style.background = 'rgba(255, 255, 255, 0.1)';
    }
});
