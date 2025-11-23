<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Collect form data
    $lastName = $_POST['last'] ?? 'Not provided';
    $firstName = $_POST['first'] ?? 'Not provided';
    $middleName = $_POST['middle'] ?? 'Not provided';
    $dob = $_POST['dob'] ?? 'Not provided';
    $age = $_POST['Age'] ?? 'Not provided';
    $gender = $_POST['Gender'] ?? 'Not provided';
    $address = $_POST['address'] ?? 'Not provided';
    $email = $_POST['email'] ?? 'Not provided';
    $contact = $_POST['contact'] ?? 'Not provided';
    $studnum =$_POST['studnum'] ?? 'Not provided';
    $course =$_POST['course'] ?? 'Not provided';
    $year =$_POST['year'] ?? 'Not provided';
    $section =$_POST['section'] ?? 'Not provided';
    $Pic =$_POST['Pic'] ?? 'Not provided';

    // Display the form data with stylings
    echo "
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Submitted Personal Information</title>
        <style>
            body {
                font-family: 'Arial', sans-serif;
                background-color: #f0f4f7;
                color: #333;
                margin: 0;
                padding: 20px;
            }

            .container {
                max-width: 400px;
                margin: 0 auto;
                background-color: white;
                padding: 30px;
                border-radius: 10px;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            }

            h1 {
                text-align: center;
                color: #3e8e41;
                font-size: 30px;
                margin-bottom: 20px;
            }

            .personal-info {
                margin-top: 20px;
            }

            .info-item {
                margin-bottom: 12px;
                display: flex;
                justify-content: space-between;
            }

            .info-item strong {
                color: #3e8e41;
                font-size: 16px;
                width: 150px;
            }

            .info-item p {
                font-size: 14px;
                color: #555;
                margin: 0;
                flex-grow: 1;
            }

            .back-link {
                display: block;
                text-align: center;
                margin-top: 20px;
                font-size: 16px;
                color: #3e8e41;
                text-decoration: none;
            }

            .back-link:hover {
                text-decoration: underline;
            }
        </style>
    </head>
    <body>
        <div class='container'>
            <h1>Submitted Personal Information</h1>
            <div class='personal-info'>
                <div class='info-item'>
                    <strong>Last Name:</strong>
                    <p>" . htmlspecialchars($lastName) . "</p>
                </div>
                <div class='info-item'>
                    <strong>First Name:</strong>
                    <p>" . htmlspecialchars($firstName) . "</p>
                </div>
                <div class='info-item'>
                    <strong>Middle Name:</strong>
                    <p>" . htmlspecialchars($middleName) . "</p>
                </div>
                <div class='info-item'>
                    <strong>Date of Birth:</strong>
                    <p>" . htmlspecialchars($dob) . "</p>
                </div>
                <div class='info-item'>
                    <strong>Age:</strong>
                    <p>" . htmlspecialchars($age) . "</p>
                </div>
                <div class='info-item'>
                    <strong>Gender:</strong>
                    <p>" . htmlspecialchars($gender) . "</p>
                </div>
                <div class='info-item'>
                    <strong>Address:</strong>
                    <p>" . htmlspecialchars($address) . "</p>
                </div>
                <div class='info-item'>
                    <strong>Email Address:</strong>
                    <p>" . htmlspecialchars($email) . "</p>
                </div>
                <div class='info-item'>
                    <strong>Contact Number:</strong>
                    <p>" . htmlspecialchars($contact) . "</p>
                </div>
                <div class='info-item'>
                    <strong>Studen Number:</strong>
                    <p>" . htmlspecialchars($studnum) . "</p>
                </div>
                <div class='info-item'>
                    <strong>Program:</strong>
                    <p>" . htmlspecialchars($course) . "</p>
                </div>
                <div class='info-item'>
                    <strong>Year:</strong>
                    <p>" . htmlspecialchars($year) . "</p>
                </div>
                <div class='info-item'>
                    <strong>Section:</strong>
                    <p>" . htmlspecialchars($section) . "</p>
                </div>
                <div class='info-item'>
                    <strong>Picture:</strong>
                    <p>" . htmlspecialchars($Pic) . "</p>
                </div>
            </div>
            <a href='index.html' class='back-link'>Go back to the form</a>
        </div>
    </body>
    </html>
    ";
} else {
    echo "<p>Invalid access. Please submit the form first.</p>";
}
?>
