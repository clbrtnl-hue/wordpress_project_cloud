<?php
/**
 * ============================================================
 * CHLOE — PERSONAL PORTFOLIO DETAILS
 * ============================================================
 * EDIT THIS FILE to change this member's personal portfolio:
 * name, role, intro, about, education, skills, projects,
 * experience, achievements, hobbies, and contact links.
 *
 * This file controls CONTENT only. For appearance, edit:
 * assets/css/members/chloe.css
 *
 * Add a profile photo by pasting its full WordPress Media
 * Library URL into the 'photo' value below.
 * ============================================================
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

return array(
        // NAME SHOWN ON PORTFOLIO
        'name' =>'Chloe Lou D. Brotonel',
        // INITIALS SHOWN WHEN THERE IS NO PHOTO
        'initials' =>'CB',
        // PROFILE PHOTO URL — PASTE WORDPRESS MEDIA URL
        'photo' =>'',
        'cover_photo' => 'http://localhost/wordpress_project_cloud/wp-content/uploads/2026/12/BGG2.jpg',
        'cover_position' => 'center 30%',
        'cutout_photo' => trailingslashit(wp_upload_dir()['baseurl']) . '2026/12/c7a4b3e6-3924-4ce1-a875-2d882e092128.png',
        // ROLE / YEAR LEVEL
        'role' => 'BSIT STUDENT · PROGRAMMER',
        // SHORT PERSONAL TAGLINE
        'tagline' =>'Curiosity is where every good idea begins.',
        // INTRODUCTION ON HOME / HERO
        'intro' =>'I am a Bachelor of Science in Information Technology student at Opol Community College. I am passionate about learning new things, exploring creative opportunities, and developing my technical and personal skills through meaningful experiences.',
        // ABOUT ME PARAGRAPH
        'about' =>'I am a dedicated and enthusiastic student who values continuous learning, creativity, and personal growth. As a National Certificate II (NC II) holder in Cookery, I have developed practical skills, discipline, patience, and teamwork. I am currently pursuing a Bachelor of Science in Information Technology at Opol Community College, where I continue to explore different areas of technology and strengthen my technical and problem-solving abilities. I believe that every experience is an opportunity to learn, grow, and improve.',
        // EDIT EDUCATION, SKILLS, RATINGS AND CONTACT QUOTE BELOW.
        'education' => array(
            array('level' => 'Elementary', 'school' => 'Igpit Elementary School', 'course' => 'Elementary Education', 'years' => '2012 – 2013', 'detail' => 'Completed elementary education and developed foundational academic skills.', 'awards' => array(), 'involvement' => array()),
            array('level' => 'Junior High School', 'school' => 'Opol National Secondary Technical School', 'course' => 'Cookery Specialization', 'years' => '2017 – 2018', 'detail' => 'Studied Cookery alongside academic subjects, including food preparation and kitchen safety.', 'awards' => array(), 'involvement' => array('Practical Cookery learning activities')),
            array('level' => 'Senior High School', 'school' => 'Opol National Secondary Technical School', 'course' => 'Technical-Vocational Education – Cookery', 'years' => '2018 – 2019', 'detail' => 'Continued practical culinary training and developed skills in food preparation and kitchen operations.', 'awards' => array('TESDA National Certificate II (NC II) Holder – Cookery'), 'involvement' => array()),
            array('level' => 'College – Previous Institution', 'school' => 'University of Science and Technology of Southern Philippines (USTP)', 'course' => 'College Education', 'years' => 'Attendance years to confirm', 'detail' => 'Pursued higher education before transferring to Opol Community College.', 'awards' => array(), 'involvement' => array()),
            array('level' => 'College', 'school' => 'Opol Community College', 'course' => 'Bachelor of Science in Information Technology', 'years' => 'Present', 'detail' => 'Currently pursuing Information Technology studies and developing practical technical skills.', 'awards' => array(), 'involvement' => array()),
        ),
        // Suggested service descriptions; confirm and edit before publishing.
        // Suggested student-level services; verify before publishing.
        'personality' => 'Thoughtful, curious, and eager to learn',
        'goal' => 'To build reliable applications and grow as a software developer.',
        'soft_skills' => 'Teamwork, patience, problem-solving',
        'about_paragraphs' => array('I am a BS Information Technology student at Opol Community College with a background in Cookery and a National Certificate II (NC II) in Cookery. My practical training taught me the value of discipline, patience, and teamwork.', 'As a student programmer, I am building my understanding of web development, databases, and coding through hands-on academic projects. I enjoy exploring practical ways to solve problems and improve my technical skills.', 'I believe every experience is an opportunity to learn, grow, and become more confident in creating useful technology.'),
        'services' => array(array('icon' => 'code', 'label' => 'PROGRAMMING', 'title' => 'Web Application Programming', 'description' => 'Developing web applications and interactive pages for academic and small-scale projects.', 'points' => array('HTML, CSS and JavaScript', 'PHP fundamentals and CRUD features', 'Responsive user interfaces')), array('icon' => 'database', 'label' => 'BACKEND', 'title' => 'Database & Application Integration', 'description' => 'Supporting the connection between application features and organized data.', 'points' => array('MySQL tables and basic queries', 'Form handling and data validation', 'Basic application integration')), array('icon' => 'check', 'label' => 'QUALITY', 'title' => 'Debugging & Testing', 'description' => 'Helping identify coding issues and improve application behavior through systematic testing.', 'points' => array('Code troubleshooting', 'Functional testing and bug fixes', 'Basic version control and setup'))),
        'interests' => array(
    array(
        'icon' => 'cook',
        'label' => 'CULINARY',
        'title' => 'Cookery',
        'description' => 'Enjoying food preparation, exploring recipes, and applying culinary skills.'
    ),
    array(
        'icon' => 'music',
        'label' => 'MUSIC',
        'title' => 'Listening to Music',
        'description' => 'Enjoying different kinds of music during free time and relaxation.'
    ),
    array(
        'icon' => 'book',
        'label' => 'READING',
        'title' => 'Reading Books',
        'description' => 'Exploring stories, gaining knowledge, and discovering new ideas through reading.'
    ),
    array(
        'icon' => 'travel',
        'label' => 'EXPLORATION',
        'title' => 'Travel',
        'description' => 'Discovering new places, experiencing different environments, and creating memories.'
    ),
    array(
        'icon' => 'learn',
        'label' => 'SELF-DEVELOPMENT',
        'title' => 'Personal Learning',
        'description' => 'Continuously learning new things, exploring interests, and developing personal skills.'
    ),
),

'hobbies' => 'Cooking, listening to music, reading books, travelling, and personal learning.',
        'skills' => array(
            'HTML' => 'Structuring accessible web pages.',
            'CSS' => 'Styling responsive layouts.',
            'JavaScript' => 'Creating interactive web elements.',
            'Databases' => 'Organizing and querying information.',
            'UI Design' => 'Designing clear user interfaces.',
        ),
        'skill_levels' => array(
            'HTML' => 65,
            'CSS' => 60,
            'JavaScript' => 45,
            'Databases' => 50,
            'UI Design' => 70,
        ),
        'sample_details' => true,
        'sample_skills' => true,
        'contact_verse' => 'I can do all things through Christ which strengtheneth me.',
        'verse_reference' => 'Philippians 4:13',
        'instagram' => 'https://www.instagram.com/solstice__cl/',
        'summary' => 'A dedicated Bachelor of Science in Information Technology student and a National Certificate II (NC II) holder in Cookery. Passionate about continuous learning, creative problem-solving, collaboration, and developing both technical and practical skills.',
        'address' => 'Zone 6, Puntakon, Igpit, Opol, Misamis Oriental',
        'phone' => '+63 993 268 3377',
        // PROJECTS — EDIT TITLE, CATEGORY, DESCRIPTION, DETAILS, TECH
        'projects' =>array(array('title'=>'Hotel Management System','category'=>'School Projects','description'=>'A hotel management project. Add the actual purpose, users, and functions included in your version.','details'=>'Project objective: add details. Problem addressed: add details. Features: list only implemented features. Personal contribution: add your role. Development process and lessons learned: add your experience.','tech'=>'Add confirmed technologies'),array('title'=>'Quiz Game','category'=>'School Projects','description'=>'An interactive quiz game project. Add its subject, intended players, and actual gameplay.','details'=>'Project objective: add details. Features: add implemented question types, scoring, and feedback. Personal contribution: add your role. Development process and lessons learned: add your experience.','tech'=>'Add confirmed technologies')),
        // EXPERIENCE / ACTIVITIES
        'experience' =>array(array('title'=>'Academic and collaborative activities','organization'=>'Opol Community College','years'=>'Add dates','detail'=>'Add school activities, team responsibilities, volunteer work, immersion, or work experience you have actually completed.')),
        // ACHIEVEMENTS / AWARDS
        'achievements' =>array('Add verified academic awards','Add certificates or training','Add IT-related participation or recognition'),
        // HOBBIES AND INTERESTS
        'hobbies' =>'Add your hobbies, favorite activities, creative interests, and things you enjoy outside school.',
        // EMAIL ADDRESS
        'email' =>'occ.brotonel.chloelou@gmail.com',
        // GALLERY — paste your WordPress Media Library image URLs.
        'gallery' => array(
            array('url' => 'http://localhost/wordpress_project_cloud/wp-content/uploads/2026/12/att.OuH0AaNT6CVd8j6__FqomiqX9_Zda1qjDHrvXdhG_Kk-1.jpeg', 'caption' => 'Gallery photo 1'),
            array('url' => 'http://localhost/wordpress_project_cloud/wp-content/uploads/2026/12/att.HCIviyWNGfTpXEDjYPZ3NV-O2M_pYoyEpSo6QneFHnE.jpeg', 'caption' => 'Gallery photo 2'),
            array('url' => 'http://localhost/wordpress_project_cloud/wp-content/uploads/2026/12/IMG_8933-scaled-1.jpeg', 'caption' => 'Gallery photo 3'),
            array('url' => 'http://localhost/wordpress_project_cloud/wp-content/uploads/2026/12/att.Nc43ahNrJpYFO25og1ggRVZ8Q0Xsed-j_mhnThsy1OE.jpeg', 'caption' => 'Gallery photo 4'),
            array('url' => 'http://localhost/wordpress_project_cloud/wp-content/uploads/2026/12/att.FYqahVbPf5VmHSG8FZor8mRYOdKidDTBQltLq2LDfFc.jpeg', 'caption' => 'Gallery photo 5'),
            array('url' => 'http://localhost/wordpress_project_cloud/wp-content/uploads/2026/12/att.Drr_zgnFVkcLX5eSEt3z4dMHzKBQb0x0S_by5dmUuuI.jpeg', 'caption' => 'Gallery photo 6'),
        ),
        // FACEBOOK PROFILE URL
        'facebook' =>'https://www.facebook.com/profile.php?id=61584617532872',
        // GITHUB PROFILE URL
        'github' =>'',
        // LINKEDIN PROFILE URL
        'linkedin' =>'',
        // RESUME FILE URL
        'resume' =>'');
