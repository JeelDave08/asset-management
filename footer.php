<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Website</title>
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Footer Styling */
        footer {
            background-color: #ffffff; /* White background color */
            color: #003366; /* Dark blue text color */
            padding: 20px 0; /* Padding around the footer */
        }

        .footer-container {
            width: 90%;
            margin: 0 auto; /* Center the footer content */
            display: flex; /* Flexbox for layout */
            flex-wrap: wrap; /* Wrap items on smaller screens */
            justify-content: space-between; /* Space out sections */
        }

        .footer-section {
            flex: 1; /* Grow sections to fill available space */
            min-width: 200px; /* Minimum width of each section */
            margin-right: 20px; /* Space between sections */
            margin-bottom: 20px; /* Space below each section */
        }

        .footer-section h2 {
            font-size: 18px; /* Font size for headings */
            margin-bottom: 10px; /* Space below headings */
            color: #003366; /* Dark blue color for headings */
        }

        .footer-section p {
            font-size: 14px; /* Font size for paragraphs */
            margin: 5px 0; /* Space between paragraphs */
        }

        .footer-section i {
            margin-right: 8px; /* Space between icon and text */
        }

        /* Specific Styles for Project Details */
        .footer-section .project-details, 
        .footer-section .developer-details, 
        .footer-section .address-details {
            color: #003366; /* Dark blue color for specific details */
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .footer-container {
                flex-direction: column; /* Stack sections vertically on smaller screens */
            }

            .footer-section {
                margin-right: 0; /* Remove right margin */
            }
        }
    </style>
</head>
<body>
    <!-- Content of your page -->

    <footer>
        <div class="footer-container">
            <div class="footer-section">
                <h2><i class="fas fa-cogs"></i> SOFTWARE REQUIREMENTS</h2>
                <p>PHP, MySQL, Apache</p>
            </div>
            <div class="footer-section">
                <h2><i class="fas fa-microchip"></i> HARDWARE REQUIREMENTS</h2>
                <p>8 GB RAM, 500 MB Disk Space</p>
            </div>
            <div class="footer-section">
                <h2><i class="fas fa-info-circle"></i> OTHER DETAILS</h2>
                <p class="project-details"><i class="fas fa-project-diagram"></i> <font color="#0000FF">PROJECT NAME</font>: IT ASSET MANAGEMENT</p>
                <p class="developer-details"><i class="fas fa-user"></i> <font color="#0000FF">DEVELOPER</font>:<br>LADVA DIPALI,<br> DAVE JEEL, <br>BORICHA DISHA</p>
                <p class="address-details"><i class="fas fa-map-marker-alt"></i> <font color="#0000FF">ADDRESS</font>: OPPOSITE FIRE BRIGADE NIRMALA SCHOOL, RAJKOT, GUJARAT - 360001</p>
            </div>
        </div>
    </footer>
</body>
</html>
