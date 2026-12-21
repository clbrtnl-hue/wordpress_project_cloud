<?php
/**
 * ============================================================
 * JOHN BRYAN — PERSONAL PORTFOLIO DETAILS
 * ============================================================
 * EDIT THIS FILE to change this member's personal portfolio:
 * name, role, intro, about, education, skills, projects,
 * experience, achievements, hobbies, and contact links.
 *
 * This file controls CONTENT only. For appearance, edit:
 * assets/css/members/john-bryan.css
 *
 * Add a profile photo by pasting its full WordPress Media
 * Library URL into the 'photo' value below.
 * ============================================================
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

return array(
        // NAME SHOWN ON PORTFOLIO
        'name' =>'John Bryan T. Mandario',
        // INITIALS SHOWN WHEN THERE IS NO PHOTO
        'initials' =>'JM',
        // PROFILE PHOTO URL — PASTE WORDPRESS MEDIA URL
        'photo' =>'',
        'cover_photo' => 'http://localhost/wordpress_project_cloud/wp-content/uploads/2026/12/BGG3.jpg',
        'cover_position' => 'center 30%',
        'cutout_photo' => 'http://localhost/wordpress_project_cloud/wp-content/uploads/2026/12/64265cc4-853e-4190-94ac-8400c436b7b5.png',
        // ROLE / YEAR LEVEL
        'role' => 'BSIT STUDENT · ANALYST',
        // SHORT PERSONAL TAGLINE
        'tagline' =>'Learn by doing. Grow by creating.',
        // INTRODUCTION ON HOME / HERO
        'intro' =>'I am an Information Technology student at Opol Community College. I continue to develop my knowledge through academic activities, teamwork, and hands-on project work. This portfolio is a place to share what I have learned and the work I have taken part in.',
        // ABOUT ME PARAGRAPH
        'about' =>'I believe learning happens through practice, curiosity, and being open to new challenges. I want to continue building my confidence in Information Technology, improve the way I solve problems, and gain experience by working on useful projects. I value collaboration and learning from the people around me. Add personal interests, hobbies, strengths, and career goals here in your own words.',
        // EDIT EDUCATION, SKILLS, RATINGS AND CONTACT QUOTE BELOW.
        // ==========================================
// EDUCATIONAL BACKGROUND
// ==========================================

'education' => array(

    // ELEMENTARY SCHOOL

    array(
        'level' => 'Elementary',

        'school' => 'Camp Evangelista Elementary School',

        'course' => 'Elementary Education',

        'years' => '2000 – 2006',

        'detail' => 'Completed elementary education at Camp Evangelista Elementary School, establishing a strong foundation in basic academic subjects and essential learning skills.',

        'awards' => array(),

        'involvement' => array(),
    ),

    // HIGH SCHOOL

    array(
        'level' => 'High School',

        'school' => 'Liceo de Cagayan University',

        'course' => 'Secondary Education',

        'years' => '2006 – 2010',

        'detail' => 'Completed secondary education at Liceo de Cagayan University, strengthening academic knowledge, critical thinking, and communication skills.',

        'awards' => array(),

        'involvement' => array(),
    ),

    // PREVIOUS COLLEGE

    array(
        'level' => 'College – Previous Institution',

        'school' => 'Liceo de Cagayan University',

        'course' => 'Undergraduate Studies',

        'years' => '2010 – 2014',

        'detail' => 'Pursued undergraduate studies at Liceo de Cagayan University as part of his academic journey and personal development.',

        'awards' => array(),

        'involvement' => array(),
    ),

    // INFORMATICS

    array(
        'level' => 'College – Previous Institution',

        'school' => 'Informatics Institute College',

        'course' => 'College Education',

        'years' => '2016 – 2017',

        'detail' => 'Continued his academic journey at Informatics Institute College, gaining additional educational experience.',

        'awards' => array(),

        'involvement' => array(),
    ),

    // CURRENT COLLEGE

    array(
        'level' => 'College – Current Institution',

        'school' => 'Opol Community College',

        'course' => 'Bachelor of Science in Information Technology',

        'years' => 'Present',

        'detail' => 'Currently pursuing a Bachelor of Science in Information Technology, with an interest in system analysis, data management, and problem-solving.',

        'awards' => array(),

        'involvement' => array(),
    ),

),
        // Suggested service descriptions; confirm and edit before publishing.
        // Suggested student-level services; verify before publishing.
        'personality' => 'Curious, observant, and open to learning',
        'goal' => 'To strengthen my analytical skills and contribute to effective information systems.',
        'soft_skills' => 'Critical thinking, teamwork, adaptability',
        'about_paragraphs' => array('I am an Information Technology student at Opol Community College. I believe learning happens through practice, curiosity, and being open to new challenges.', 'As a student analyst, I am interested in understanding how systems work, identifying user needs, and organizing information to support better decisions. I continue to develop my knowledge through academic projects and practical activities.', 'I value collaboration and learning from others as I work toward becoming more confident in solving technology-related problems.'),
        'services' => array(array('icon' => 'network', 'label' => 'SYSTEM ANALYSIS', 'title' => 'Requirements & Workflow Analysis', 'description' => 'Understanding user needs and translating them into clear system requirements.', 'points' => array('Requirements gathering', 'Current and proposed workflows', 'Process and use-case analysis')), array('icon' => 'database', 'label' => 'DATA ANALYSIS', 'title' => 'Data & Database Analysis', 'description' => 'Organizing information and examining data structures for academic systems.', 'points' => array('Data organization and basic SQL', 'Entity relationships and ER diagrams', 'Simple data summaries and validation')), array('icon' => 'design', 'label' => 'SYSTEM DESIGN', 'title' => 'System Modeling & Evaluation', 'description' => 'Supporting system planning and evaluating whether proposed features meet requirements.', 'points' => array('UML and process diagrams', 'Functional requirements review', 'Testing and improvement recommendations'))),
      // HOBBIES AND PERSONAL INTERESTS

'interests' => array(

    array(
        'icon' => 'game',
        'label' => 'GAMING',
        'title' => 'Online Gaming',
        'description' => 'Enjoys playing online games as a way to relax while developing strategic thinking, teamwork, and decision-making skills.',
    ),

    array(
        'icon' => 'network',
        'label' => 'TECHNOLOGY',
        'title' => 'Hardware Setup',
        'description' => 'Enjoys assembling, configuring, and exploring computer hardware, peripherals, and system setups.',
    ),

    array(
        'icon' => 'database',
        'label' => 'ANALYTICAL THINKING',
        'title' => 'System & Data Analysis',
        'description' => 'Interested in examining information, understanding system processes, identifying problems, and exploring practical solutions.',
    ),

    array(
        'icon' => 'globe',
        'label' => 'EXPLORATION',
        'title' => 'Travelling',
        'description' => 'Enjoys exploring new destinations, discovering different environments, and gaining meaningful experiences through travel.',
    ),

),
        'skills' => array(
            'HTML & CSS' => 'Sample: Building responsive web layouts.',
            'JavaScript' => 'Sample: Writing basic scripts and events.',
            'PHP' => 'Sample: Developing server-side logic.',
            'MySQL' => 'Sample: Managing structured data.',
            'Networking' => 'Sample: Understanding network fundamentals.',
        ),
        'skill_levels' => array(
            'HTML & CSS' => 60,
            'JavaScript' => 50,
            'PHP' => 45,
            'MySQL' => 55,
            'Networking' => 65,
        ),
        'sample_details' => false,
        'contact_verse' => 'Commit thy works unto the LORD, and thy thoughts shall be established.',
        'verse_reference' => 'Proverbs 16:3',
        'instagram' => 'https://www.instagram.com/johnnnnnkafffa/',
        'summary' => 'Sample summary: An Information Technology student interested in continuous learning, collaboration, and practical technology skills.',
        'address' => 'Patag Camp Evangelista, Cagayan De Oro City',
        'phone' => '+639656609014',
        // PROJECTS — EDIT TITLE, CATEGORY, DESCRIPTION, DETAILS, TECH
        'projects' =>array(array('title'=>'Hotel Management System','category'=>'School Projects','description'=>'A hotel management project. Add the actual purpose, users, and functions included in your version.','details'=>'Project objective: add details. Problem addressed: add details. Features: list only implemented features. Personal contribution: add your role. Development process and lessons learned: add your experience.','tech'=>'Add confirmed technologies'),array('title'=>'Quiz Game','category'=>'School Projects','description'=>'An interactive quiz game project. Add its subject, intended players, and actual gameplay.','details'=>'Project objective: add details. Features: add implemented question types, scoring, and feedback. Personal contribution: add your role. Development process and lessons learned: add your experience.','tech'=>'Add confirmed technologies')),
        // EXPERIENCE / ACTIVITIES
        'experience' =>array(array('title'=>'Academic and collaborative activities','organization'=>'Opol Community College','years'=>'Add dates','detail'=>'Add school activities, team responsibilities, volunteer work, immersion, or work experience you have actually completed.')),
        // ACHIEVEMENTS / AWARDS
        'achievements' =>array('Add verified academic awards','Add certificates or training','Add IT-related participation or recognition'),
        // HOBBIES AND INTERESTS
        'hobbies' =>'Add your hobbies, favorite activities, creative interests, and things you enjoy outside school.',
        // EMAIL ADDRESS
        'email' =>'mandariojohnbryan@gmail.com',
        // GALLERY — paste your WordPress Media Library image URLs.
        'gallery' => array(
            array('url' => 'http://localhost/wordpress_project_cloud/wp-content/uploads/2026/12/att.IMydbXueJtCo6rgnq29CMVuCGCfAlOC6yFVkoKmybyg.jpeg', 'caption' => 'Gallery photo 1'),
            array('url' => 'http://localhost/wordpress_project_cloud/wp-content/uploads/2026/12/att.DrEBJgojk7izeMHLqwyZAoapb_1ofoBzcgxEM8_k2rQ-1.jpeg', 'caption' => 'Gallery photo 2'),
            array('url' => 'http://localhost/wordpress_project_cloud/wp-content/uploads/2026/12/att.GO3AfS432MRfOjoaCbj37QwugaO_gVvWskITWbHb-Xs.jpeg', 'caption' => 'Gallery photo 3'),
            array('url' => 'http://localhost/wordpress_project_cloud/wp-content/uploads/2026/12/att.2SmIyzE0VHoIc3ptlw6jPgxZvKJBxRf3KViUPpktQAQ.jpeg', 'caption' => 'Gallery photo 4'),
            array('url' => 'http://localhost/wordpress_project_cloud/wp-content/uploads/2026/12/att.vWXjgGsWtlZo_umESQr-i86SMQ0fMubk_zdX0TiJtoM.jpeg', 'caption' => 'Gallery photo 5'),
            array('url' => 'http://localhost/wordpress_project_cloud/wp-content/uploads/2026/12/IMG_9011.jpeg', 'caption' => 'Gallery photo 6'),
        ),
        // FACEBOOK PROFILE URL
        'facebook' =>'https://www.facebook.com/jbmandario',
        // GITHUB PROFILE URL
        'github' =>'',
        // LINKEDIN PROFILE URL
        'linkedin' =>'',
        // RESUME FILE URL
        'resume' =>'');
