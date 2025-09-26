function sendFeedback() {
    console.log("sendFeedback function called");

    // GET YUNG ID SA FEEDBACK MODAL //
    const firstName = document.getElementById('firstName2').value;
    const email = document.getElementById('email2').value;
    const lastName = document.getElementById('lastName2').value;
    const rating = document.querySelector('input[name="rating"]:checked')?.value;
    const comment = document.getElementById('comment2').value;

    console.log({ firstName, email, lastName, rating, comment });

    if (!firstName || !email || !rating || !comment) {
        alert("Please fill in all required fields.");
        return;
    }

    if (!email.includes('@')) {
        alert("Please enter a valid email address or please include an @!");
        return;
    }

    // DAPAT SAME ID NUNG SA LEFT DUN SA TEMPLATE SA EMAIL.JS //
    const templateParams = {
        from_name: firstName + ' ' + lastName,
        from_email: email,
        rating: rating,
        message: comment
    };

    // KUNIN YUNG SERVICE, TEMPLATE, AT PUBLIC KEY NANG ACCOUNT MO SA EMAIL.JS //
    emailjs.send('service_z2f18s2', 'template_tp6ldmx', templateParams, 'IRmjbHzUdROSgGlGH')
        .then((response) => {
            console.log('SUCCESS!', response.status, response.text);
            alert('Feedback sent successfully!');

            //CLEAR YUNG MGA FIELDS//
            document.getElementById('firstName2').value = "";
            document.getElementById('lastName2').value = "";
            document.getElementById('email2').value = "";
            document.getElementById('comment2').value = "";
            document.querySelector('input[name="rating"]:checked').checked = false;
            document.getElementById("star1").checked = true; 

        }, (error) => {
            console.error('FAILED...', error);
            alert('There was an error sending your feedback!');
        });
}
