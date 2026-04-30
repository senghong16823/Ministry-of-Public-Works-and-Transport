<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>MPWT - Compact Professional Footer</title>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;500;600;700&family=Moul&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/616ea5b92e.js" crossorigin="anonymous"></script>

    <style>
        :root {
            --primary-blue: #1b2861;
            --primary-dark: #151f4a; /* ពណ៌សម្រាប់ផ្នែកបាតក្រោមបង្អស់ */
            --accent-green: #1cc6a4;
            --white: #ffffff;
            --text-gray: #94a3b8;
            --border-light: rgba(255, 255, 255, 0.08);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Kantumruy Pro', sans-serif;
        }

        footer {
            background: var(--primary-blue);
            color: var(--white);
            padding: 60px 0 0 0; /* ដក padding bottom ចេញដើម្បីឱ្យជាប់ជើងក្រោម */
            border-top: 4px solid var(--accent-green);
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: repeat(4, 1fr); 
            gap: 40px;
            padding-bottom: 40px;
        }

        .footer-column h3 {
            font-family: 'Moul', serif;
            font-size: 15px;
            color: var(--white);
            font-weight: normal;
            margin-bottom: 25px;
            position: relative;
            padding-bottom: 12px;
            letter-spacing: 0.5px;
        }

        .footer-column h3::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 40px;
            height: 2px;
            background-color: var(--accent-green);
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 12px;
            display: flex;
            align-items: flex-start;
            gap: 8px;
        }

        .footer-links li a {
            font-size: 13.5px;
            line-height: 1.6;
            color: var(--text-gray);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .footer-links li a:hover {
            color: var(--accent-green);
            transform: translateX(5px);
        }

        /* សម្រាប់ផ្នែកព័ត៌មានទំនាក់ទំនង */
        .contact-list i {
            color: var(--accent-green);
            font-size: 14px;
            margin-top: 4px;
        }

        .social-icons {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        .social-icons a {
            width: 36px;
            height: 36px;
            background: rgba(255, 255, 255, 0.05);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%; /* ប្តូរមកជារង្វង់វិញមើលទៅទន់ភ្លន់ជាង */
            color: white;
            font-size: 15px;
            transition: 0.3s;
            border: 1px solid var(--border-light);
        }

        .social-icons a:hover {
            background: var(--accent-green);
            color: var(--primary-blue);
            transform: translateY(-3px);
            border-color: var(--accent-green);
        }

        .copyright {
            background-color: var(--primary-dark); /* ប្រើពណ៌ខៀវចាស់កុំឱ្យដាច់ខ្លាំង */
            padding: 25px 20px;
            text-align: center;
            border-top: 1px solid var(--border-light);
        }

        .copyright p {
            font-size: 13px;
            color: var(--text-gray);
            letter-spacing: 0.3px;
        }

        .copyright strong {
            color: var(--white);
            font-weight: 500;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .footer-container { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 600px) {
            .footer-container { 
                grid-template-columns: 1fr; 
                text-align: center; 
                gap: 50px;
            }
            .footer-column h3::after { left: 50%; transform: translateX(-50%); }
            .footer-links li { justify-content: center; }
            .social-icons { justify-content: center; }
        }
    </style>
</head>
<body>

    <footer>
        <div class="footer-container">
            <div class="footer-column">
                <h3>អំពីក្រសួង</h3>
                <ul class="footer-links">
                    <li><a href="#"><i class="" style="font-size: 10px;"></i> បេសកកម្ម និងចក្ខុវិស័យ</a></li>
                    <li><a href="#"><i class="" style="font-size: 10px;"></i> សាររដ្ឋមន្ត្រី</a></li>
                    <li><a href="#"><i class="" style="font-size: 10px;"></i> រចនាសម្ព័ន្ធក្រសួង</a></li>
                </ul>
                
                <div class="social-icons">
                    <a href="#" class="fab fa-facebook-f" title="Facebook"></a>
                    <a href="#" class="fab fa-telegram-plane" title="Telegram"></a>
                    <a href="#" class="fab fa-youtube" title="YouTube"></a>
                </div>
            </div>

            <div class="footer-column">
                <h3>សេវាសាធារណៈ</h3>
                <ul class="footer-links">
                    <li><a href="#">ចុះបញ្ជីយានជំនិះ</a></li>
                    <li><a href="#">ត្រួតពិនិត្យបច្ចេកទេស</a></li>
                    <li><a href="#">ផ្តល់បណ្ណបើកបរ</a></li>
                    <li><a href="#">អាជ្ញាបណ្ណដឹកជញ្ជូន</a></li>
                </ul>
            </div>

            <div class="footer-column">
                <h3>ហេដ្ឋារចនាសម្ព័ន្ធ</h3>
                <ul class="footer-links">
                    <li><a href="#">ផ្លូវល្បឿនលឿន</a></li>
                    <li><a href="#">ប្រព័ន្ធចម្រោះទឹក</a></li>
                    <li><a href="#">ផ្លូវថ្នល់ជាតិ</a></li>
                    <li><a href="#">ភស្តុភារកម្ម</a></li>
                </ul>
            </div>

            <div class="footer-column">
                <h3>ទំនាក់ទំនង</h3>
                <ul class="footer-links contact-list">
                    <li>
                        <i class="fas fa-map-marker-alt"></i>
                        <a href="#">ផ្លូវលេខ ៥៩៨ សង្កាត់ច្រាំងចំរេះ២ ខណ្ឌប្ញស្សីកែវ ភ្នំពេញ</a>
                    </li>
                    <li>
                        <i class="fas fa-envelope"></i>
                        <a href="mailto:info@mpwt.gov.kh">info@mpwt.gov.kh</a>
                    </li>
                    <li>
                        <i class="fa-solid fa-globe"></i>
                        <a href="tel:1275">www.mpwt.gov.kh</a>
                    </li>
                    <li>
                        <i class="fas fa-phone-alt"></i>
                        <a href="tel:1275">ទូរស័ព្ទ: ១២៧៥ (ឥតគិតថ្លៃ)</a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="copyright">
            <p>© 2026 រក្សាសិទ្ធគ្រប់យ៉ាងដោយ <strong>ក្រសួងសាធារណការ និងដឹកជញ្ជូន</strong></p>
        </div>
    </footer>

</body>
</html>