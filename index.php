<?php include 'header.php'; ?>

<div class="image-container">
    <style>
        /* Image Container Styling */
        .image-container {
            text-align: center;
            margin: 10px 0;
        }

        .welcome-image {
            width: 1500px;
            height: 1000px;
            max-width: 100%;
        }

        /* Animation for headings */
        @keyframes textAnimation {
            0% {
                color: #003366;
                transform: scale(1);
            }
            50% {
                color: #FF6347; /* Changes to a different color */
                transform: scale(1.2); /* Grows slightly */
            }
            100% {
                color: #003366;
                transform: scale(1); /* Back to normal size */
            }
        }

        /* Apply animation to all headings */
        h2, .information-heading, .details-heading {
            animation: textAnimation 3s infinite; /* Infinite looping animation */
        }

        /* New CSS for the software component images */
        .software-images img {
            display: inline-block;
            width: 200px;
            height: 200px;
            margin: 15px;
        }

        .information-content {
            text-align: center;
            margin: 20px;
        }

        .information-heading, .details-heading {
            color: #FFFFFF;
            background-color: #003366;
            font-size: 28px;
            padding: 10px;
            margin-bottom: 20px;
        }

        .information-paragraph, .details-paragraph {
            color: #003366;
            font-size: 20px;
            line-height: 1.6;
            margin-bottom: 20px;
            text-align: left;
            max-width: 1200px;
            margin: 0 auto;
        }

        .software-content {
            text-align: center;
            margin: 20px;
        }

        .software-heading {
            color: #003366;
            font-size: 24px;
            margin-bottom: 10px;
        }

        .software-paragraph {
            color: #003366;
            font-size: 18px;
            line-height: 1.6;
            margin-bottom: 20px;
            text-align: left;
            max-width: 1200px;
            margin: 0 auto;
        }
    </style>

    <img src="image/5.jpg" alt="Welcome Image" class="welcome-image">
</div>

<div class="information-content">
    <h2 class="information-heading">Information Management in Asset Management</h2>
    <p class="information-paragraph">
        Asset information management plays a crucial role in optimizing the efficiency and effectiveness of asset management processes. It involves the integration and aggregation of data from diverse sources, including documents, drawings, and various data formats. By consolidating this information in a centralized system, organizations ensure that all relevant data is readily accessible and up-to-date. This centralization not only enhances data reliability but also improves decision-making by providing a comprehensive view of asset performance and condition.
        <br><br>
        Effective asset information management enables organizations to track asset lifecycle, manage maintenance schedules, and make informed investment decisions. It supports better risk management by providing insights into asset vulnerabilities and performance trends. Additionally, a well-managed information system helps in complying with regulatory requirements and industry standards, ensuring that asset management practices are both efficient and compliant.
        <br><br>
        In summary, robust asset information management is essential for achieving operational excellence, reducing costs, and extending the lifespan of assets. By leveraging a centralized information system, organizations can streamline operations, enhance data accuracy, and ultimately drive greater value from their assets.
    </p>
</div>

<div class="image-container"> 
    <img src="image/palak.jpg" alt="Additional Image" class="welcome-image" height="300" width="500">
</div>

<div class="information-content">
    <h2 class="details-heading">Hardware Components Details</h2>
    <p class="details-paragraph">
        <strong>Power Supply:</strong> The power supply unit (PSU) provides electrical power to the computer components. It converts AC power from the wall outlet into the DC power needed by the computer. A reliable PSU is crucial for system stability and longevity.
        <br><br>
        <strong>Motherboard:</strong> The motherboard is the main circuit board of the computer, connecting all the components. It hosts the CPU, memory, and other essential components, providing pathways for data transfer between them.
        <br><br>
        <strong>CPU:</strong> The Central Processing Unit (CPU) is often referred to as the brain of the computer. It performs instructions defined by software and executes the majority of the computing tasks.
        <br><br>
        <strong>Mouse:</strong> A mouse is an input device used to interact with the computer interface. It allows users to point, click, and scroll through content.
        <br><br>
        <strong>Webcam:</strong> A webcam is a video input device used for capturing video and images. It is commonly used for video calls, streaming, and recording.
        <br><br>
        <strong>Graphic Card:</strong> The graphic card, or GPU, is responsible for rendering images, videos, and animations. It enhances graphical performance and is essential for gaming and graphic-intensive tasks.
        <br><br>
        <strong>Hard Disk:</strong> The hard disk drive (HDD) stores all the data on the computer, including the operating system, applications, and files. It is a non-volatile storage device that retains data even when the power is off.
        <br><br>
        <strong>Case:</strong> The case, or chassis, houses all the computer components. It provides physical protection, cooling, and organization for the internal hardware.
        <br><br>
        <strong>RAM:</strong> Random Access Memory (RAM) is the computer's short-term memory, used for storing data that is actively being used or processed. More RAM allows for better multitasking and performance.
        <br><br>
        <strong>Audio Card:</strong> The audio card, or sound card, handles the processing of audio signals. It enables high-quality sound output and input for multimedia applications.
        <br><br>
        <strong>Monitor:</strong> The monitor displays visual output from the computer. It is the primary interface for interacting with the computer's graphical user interface.
        <br><br>
        <strong>Keyboard:</strong> The keyboard is an input device used for typing and issuing commands. It is essential for data entry and navigation within the computer system.
    </p>
</div>
<br>
<div class="information-content">
    <h2 class="details-heading">Software Part</h2>
</div>
<br>

<div class="image-container software-images"> 
    <img src="image/xampp.jpg" alt="XAMPP Image">
    <img src="image/dream.jpg" alt="Dreamweaver Image">
    <img src="image/crome.jpg" alt="Chrome Image">
</div>
<br>
<div class="information-content">
    <h2 class="details-heading">Software Part details</h2>
</div>
<br>

<div class="software-content">
    <h2 class="software-heading">XAMPP</h2>
    <p class="software-paragraph">
        XAMPP is a free and open-source cross-platform web server solution stack package developed by Apache Friends. It consists mainly of the Apache HTTP Server, MariaDB database, and interpreters for scripts written in the PHP and Perl programming languages. XAMPP is designed to be easy to install and use, providing a local development environment that allows developers to test their websites and applications before deploying them to a live server. It is widely used for web development due to its simplicity and ease of use.
    </p>
    <h2 class="software-heading">Dreamweaver</h2>
    <p class="software-paragraph">
        Adobe Dreamweaver is a proprietary web development tool developed by Adobe Inc. It provides a comprehensive integrated development environment (IDE) for creating websites and web applications. Dreamweaver offers a visual interface for designing web pages as well as a code editor for writing and editing HTML, CSS, JavaScript, and other web technologies. It includes features such as code completion, live preview, and integration with version control systems, making it a popular choice among web designers and developers.
    </p>
    <h2 class="software-heading">Google Chrome</h2>
    <p class="software-paragraph">
        Google Chrome is a free and open-source web browser developed by Google. Known for its speed, simplicity, and security, Chrome has become one of the most popular browsers worldwide. It offers a minimalist user interface, robust performance, and various features such as synchronization of bookmarks and passwords across devices, a built-in task manager, and extensive support for web standards. Chrome also provides a vast library of extensions and apps through the Chrome Web Store, enhancing its functionality and user experience.
    </p>
</div>

<?php include 'footer.php'; ?>
