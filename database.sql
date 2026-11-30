-- MCA Department Database
-- Vidya Bharati Mahavidyalaya, Amravati
-- Import this file via phpMyAdmin

CREATE DATABASE IF NOT EXISTS mca_dept;
USE mca_dept;

-- Admin Table
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO admin (username, password) VALUES ('admin', MD5('admin123'));

-- Faculty Table
CREATE TABLE IF NOT EXISTS faculty (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    designation VARCHAR(100) NOT NULL,
    qualification VARCHAR(200) NOT NULL,
    photo VARCHAR(255) DEFAULT 'default.png',
    is_hod TINYINT(1) DEFAULT 0,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO faculty (name, designation, qualification, is_hod, sort_order) VALUES
('Dr. Priya Sharma', 'Head of Department', 'Ph.D. (Computer Science), M.C.A.', 1, 1),
('Prof. Rajesh Kulkarni', 'Assistant Professor', 'M.Tech (CS), M.C.A.', 0, 2),
('Prof. Sunita Deshmukh', 'Assistant Professor', 'M.C.A., NET Qualified', 0, 3),
('Prof. Amit Wankhade', 'Assistant Professor', 'M.Tech (IT)', 0, 4),
('Prof. Neha Bhavsar', 'Assistant Professor', 'M.C.A., SET Qualified', 0, 5),
('Prof. Vikas Thakare', 'Assistant Professor', 'M.C.A., NET Qualified', 0, 6);

-- Notices Table
CREATE TABLE IF NOT EXISTS notices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    is_important TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO notices (title, description, is_important) VALUES
('MCA Semester I Examination Schedule 2024-25', 'The examination schedule for MCA Semester I has been released. Students are advised to check the timetable and prepare accordingly. Examinations will commence from December 15, 2024.', 1),
('Project Submission Guidelines', 'All MCA final year students must submit their project reports by January 10, 2025. The reports should follow the prescribed format available in the department office.', 1),
('Guest Lecture on Artificial Intelligence', 'A guest lecture on "Emerging Trends in Artificial Intelligence" is scheduled on November 25, 2024. Attendance is mandatory for all MCA students.', 0),
('Library Book Issue Holiday Notice', 'Library will remain closed on November 20, 2024 due to maintenance work. Students are requested to plan accordingly.', 0),
('Scholarship Application Last Date', 'Applications for Government Scholarship (EBC/OBC/SC/ST) are open. Last date for submission is December 5, 2024. Contact the administrative office for details.', 0);

-- Events Table
CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    event_date DATE NOT NULL,
    event_time VARCHAR(50) DEFAULT NULL,
    venue VARCHAR(200) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO events (title, description, event_date, event_time, venue) VALUES
('TechFest 2025 - Annual Technical Festival', 'Annual technical festival of MCA Department featuring coding competitions, project exhibitions, and technical quizzes.', '2025-02-14', '10:00 AM', 'College Auditorium'),
('Workshop on Python & Django', 'Two-day hands-on workshop on Python programming and Django framework for web development.', '2025-01-20', '9:30 AM', 'MCA Computer Lab'),
('Alumni Meet 2025', 'Annual alumni meet and interaction session with current students. Career guidance and industry insights by alumni.', '2025-01-10', '11:00 AM', 'College Hall'),
('Seminar on Cloud Computing', 'Expert seminar on Cloud Computing and its applications in modern software industry.', '2025-03-05', '2:00 PM', 'MCA Seminar Hall');

-- Gallery Table
CREATE TABLE IF NOT EXISTS gallery (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
--Placement Table
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    class VARCHAR(50),
    company VARCHAR(255),
    package DECIMAL(5,2) NULL
);

-- Syllabus Table
CREATE TABLE IF NOT EXISTS syllabus (
    id INT AUTO_INCREMENT PRIMARY KEY,
    semester TINYINT NOT NULL COMMENT '1 to 4',
    subject_name VARCHAR(255) NOT NULL,
    subject_code VARCHAR(50) DEFAULT NULL,
    subject_type ENUM('Theory','Practical','Elective','Project') DEFAULT 'Theory',
    credits TINYINT DEFAULT NULL,
    description TEXT DEFAULT NULL,
    pdf_file VARCHAR(255) DEFAULT NULL,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO syllabus (semester, subject_name, subject_code, subject_type, credits, description, sort_order) VALUES

-- ======================================================
-- SEMESTER I  (Total Credits: 27)
-- Source: SGB Amravati University Direction No.21/2021
-- ======================================================
(1, 'Advanced Computer Architecture',                  'MCA20101', 'Theory',    3,
 'Amdahl''s law, Von Neumann architecture, ALU design, RISC/CISC instruction sets, pipeline processing, parallel processing, multiprocessor architectures, EPIC architecture, virtual memory, I/O systems. (60 Hrs)',
 1),

(1, 'Data Structure & Algorithms',                     'MCA20102', 'Theory',    4,
 'Algorithmic complexity, string processing, linear arrays, linked lists, stacks, queues, trees, binary trees, Huffman algorithm, graph theory, Warshall''s algorithm, sorting: bubble, quick, heap, insertion, selection, radix. (60 Hrs)',
 2),

(1, 'Operating System',                                'MCA20103', 'Theory',    4,
 'Process concept, CPU scheduling, process synchronization, semaphores, deadlocks, memory management, paging, segmentation, virtual memory, file systems, I/O systems, disk scheduling, protection and security. (60 Hrs)',
 3),

(1, 'Data Communication & Networks',                   'MCA20104', 'Theory',    4,
 'Data transmission modes, transmission media, modulation, multiplexing, switching, OSI/TCP-IP models, HTTP, FTP, SMTP, DNS, TCP/UDP, IP addressing, IPv4/IPv6, data link layer, ALOHA, Ethernet, wireless communication, Bluetooth. (60 Hrs)',
 4),

(1, 'Mathematics & Statistical Techniques',            'MCA20105', 'Theory',    4,
 'Linear algebra, eigenvalues, permutations & combinations, probability theory, functions & derivatives, measures of central tendency, measures of dispersion, variance, correlation, regression, time series analysis. (60 Hrs)',
 5),

(1, 'Open Elective 1 (Choice Based Credit)',           'MCA20106', 'Elective',  2,
 'Students choose from: Online Course (4 weeks), Project Activity, Paper/Poster Presentation, Soft Skill Programme, Internship (30 hrs), Field Visit (15 hrs), Startup, Yoga/Meditation Camp, or other approved activities. (2 Credits)',
 6),

(1, 'Lab 1 – Object Oriented Programming in Java',    'MCA20107', 'Practical', 3,
 'Java basics, OOP concepts (classes, inheritance, polymorphism, interfaces, packages), exception handling, multithreading, Java I/O, generic programming, collections framework, Swing GUI. (34 Hrs)',
 7),

(1, 'Lab 2 – Data Structure and Algorithms',          'MCA20108', 'Practical', 1,
 'Programs on searching (linear, binary), sorting (bubble, selection, insertion), matrix operations, linked list, stack, queue, tree traversal, graph using adjacency matrix. (30 Hrs)',
 8),

(1, 'Lab 3 – Operating System',                       'MCA20109', 'Practical', 1,
 'Linux commands, shell scripting, file operations, FCFS/SJF/Round Robin/Priority scheduling, paging, segmentation, FIFO page replacement, FCFS/SCAN disk scheduling. (10 Hrs)',
 9),

(1, 'Lab 4 – Mathematics & Statistical Techniques',   'MCA20110', 'Practical', 1,
 'Programs on linear algebra, probability, permutations & combinations, derivatives, graphical representation, central tendency, dispersion, correlation, regression, time series using C/C++/Java or R/SAS. (30 Hrs)',
 10),

-- ======================================================
-- SEMESTER II  (Total Credits: 26)
-- Source: SGB Amravati University Notification No.37/2021
-- ======================================================
(2, 'Client Server Computing',                         'MCA20201', 'Theory',    4,
 'JDBC, Servlets (lifecycle, cookies, session management), JSP (scripting, directives, JavaBeans, JSTL), JavaScript (ES6+, event handling), Hibernate ORM, Struts MVC framework, MVC-2 design pattern. (60 Hrs)',
 1),

(2, 'Artificial Intelligence & Applications',          'MCA20202', 'Theory',    4,
 'Intelligent agents, problem solving, knowledge representation, propositional & first-order logic, forward/backward chaining, resolution, planning (STRIPS), constraint satisfaction, NLP, robotics, machine learning (supervised, unsupervised, SVM, neural networks). (60 Hrs)',
 2),

(2, 'Advance Database Management Systems',             'MCA20203', 'Theory',    4,
 'Relational algebra, SQL (DDL/DML/DCL/TCL), E-R model, normalization (1NF–BCNF, MVD), physical storage, B+-tree indexing, hashing, transactions, concurrency control (locking, deadlocks), recovery (ARIES), distributed databases, big data & analytics. (60 Hrs)',
 3),

(2, 'Software Engineering',                            'MCA20204', 'Theory',    4,
 'Software process models (linear, RAD, evolutionary), project management (W5HH), metrics & indicators, risk management, project scheduling, SQA, SCM, requirement engineering, software architecture, UI design, component-level design, white-box & black-box testing, debugging. (60 Hrs)',
 4),

(2, 'Elective 1 (choose one): Computer Graphics / Data Security / Optimization Techniques', 'MCA20205', 'Elective', 4,
 'Computer Graphics: scan conversion, 2D/3D transformations, clipping, projections, bezier curves. OR Data Security: program security, OS security, DB security, network security, legal/ethical issues. OR Optimization Techniques: LP, transportation, assignment, game theory, CPM/PERT. (60 Hrs)',
 5),

(2, 'Open Elective 2 (Choice Based Credit)',           'MCA20206', 'Elective',  2,
 'Students choose from: Online Course (4 weeks), Project Activity, Paper/Poster Presentation, Soft Skill Programme, Internship (30 hrs), Field Visit (15 hrs), Startup, Yoga/Meditation Camp, or other approved activities. (2 Credits)',
 6),

(2, 'Lab 5 – Client Server Computing',                'MCA20207', 'Practical', 1,
 'JDBC programs (CRUD, stored procedures), Servlet programs (cookies, session management), JSP programs (JavaBeans, JSTL), JavaScript validation, Hibernate implementation, Struts MVC, mini project integrating all concepts. (30 Hrs)',
 7),

(2, 'Lab 6 – Artificial Intelligence & Applications', 'MCA20208', 'Practical', 1,
 'At least 6 practicals in LISP, 6 in PROLOG, chatbot development, NLP using open source tools, robot simulation, machine learning classification (real/fake information). (30 Hrs)',
 8),

(2, 'Lab 7 – Elective 1 (Computer Graphics / Data Security / Optimization Techniques)', 'MCA20209', 'Practical', 1,
 'Computer Graphics: DDA/Bresenham line, midpoint circle, 2D/3D transformations, Cohen-Sutherland clipping, Bezier curve, polygon clipping, projections. OR Data Security: network security study, encryption algorithms. OR Optimization: NWC, LCM, VAM, game theory, CPM, PERT programs. (30 Hrs)',
 9),

(2, 'Lab 8 – Mini Project',                           'MCA20210', 'Project',   1,
 'Students complete a mini project at end of semester to strengthen understanding of fundamentals through effective application of courses learnt. (30 Hrs)',
 10),

-- ======================================================
-- SEMESTER III  (Total Credits: 26)
-- Source: SGB Amravati University Notification No.139/2021
-- ======================================================
(3, 'Data Analytics',                                  'MCA20301', 'Theory',    4,
 'Data analytics vs data analysis, big data architectures, Python basics (variables, collections, OOP), NumPy, Pandas, SciPy, Scikit-Learn, Scrapy, data visualization (Matplotlib, Seaborn, Plotly, Folium), R programming (data types, vectors, data frames, statistical analysis: regression, distribution, decision tree, random forest, time series). (48 Hrs)',
 1),

(3, 'Cloud Computing',                                 'MCA20302', 'Theory',    4,
 'Cloud architecture, SOA, web services, grid/utility computing, virtualization (Xen, KVM, VMware, Hyper-V), load balancing, storage (GFS, HDFS, BigTable, HBase, Dynamo), IaaS (AWS, Azure, Google), SLA lifecycle, cloud monitoring, security (identity management, data security), fog computing, open source clouds. (48 Hrs)',
 2),

(3, 'Web Technology',                                  'MCA20303', 'Theory',    4,
 'HTML5 & XHTML (canvas, SVG, geolocation, drag & drop), CSS3 (flexbox, 2D/3D transforms, animations, responsive design), Angular 8/11 (components, data binding, directives, routing, services, forms), TypeScript (types, interfaces, classes, modules, decorators), Angular CLI. (48 Hrs)',
 3),

(3, 'Elective 2 (choose one): Animation & Movie Making / Cyber Security & Digital Forensic / Block Chain Technology', 'MCA20304', 'Elective', 4,
 'Animation & Movie Making: animation principles, Flash, frame-by-frame/motion animation, sound, action scripts, publishing, video editing and production. OR Cyber Security & Digital Forensic: cyber threats, malware, botnets, attack graphs, critical infrastructure protection, digital forensics, evidence collection. OR Block Chain Technology: distributed consensus, cryptography, Bitcoin, Ethereum, smart contracts, DAO, cryptocurrency regulation, IoT applications. (48 Hrs)',
 4),

(3, 'Elective 3 (choose one): Software Testing / Mobile Application Development / Internet of Things / Soft Computing', 'MCA20305', 'Elective', 4,
 'Software Testing: testing fundamentals, SDLC testing levels, static/dynamic testing (black-box, white-box, gray-box), test management, testing tools, OO testing. OR Mobile App Development: J2ME, Android architecture, Eclipse/ADT, activity lifecycle, UI design, SQLite, publishing. OR Internet of Things: IoT architecture, enabling technologies, Arduino, Raspberry Pi, sensors, data management, home automation. OR Soft Computing: fuzzy sets/logic, neural networks, genetic algorithms, MATLAB/Python implementation. (48 Hrs)',
 5),

(3, 'Open Elective 3 (Choice Based Credit)',           'MCA20306', 'Elective',  2,
 'Students choose from: Online Course (4 weeks), Project Activity, Paper/Poster Presentation, Soft Skill Programme, Internship (30 hrs), Field Visit (15 hrs), Startup, Yoga/Meditation Camp, or other approved activities. (2 Credits)',
 6),

(3, 'Lab 7 – Data Analytics using Python/R',          'MCA20307', 'Practical', 1,
 'Python programs: data types, lists/tuples/dictionaries, classes, file handling, NumPy arrays, Pandas DataFrames (missing values), visualization (Matplotlib, Seaborn, Folium), reading CSV/text datasets, R programs on iris dataset using subset/aggregate functions. (30 Hrs)',
 7),

(3, 'Lab 8 – Web Technology',                         'MCA20308', 'Practical', 1,
 'HTML5 (table, forms, video, canvas), CSS3 (background, animation), TypeScript (arrays, strings), Angular (pipes, components, registration form, calculator, login form with Angular Materials/Bootstrap). (30 Hrs)',
 8),

(3, 'Lab 9 – Elective 2 Lab (Animation / Cyber Security / Block Chain)', 'MCA20309', 'Practical', 1,
 'Animation: Flash shapes/layers/symbols/animation/action script. OR Cyber Security: case studies, cyber tools, port scanning (Nmap), data hiding (OpenStego), digital forensics report generation. OR Blockchain: Hadoop commands, hash tables, simple blockchain, Ethereum with Geth, smart contracts in Solidity. (30 Hrs)',
 9),

(3, 'Lab 10 – Elective 3 Lab (Software Testing / Mobile App Dev / IoT / Soft Computing)', 'MCA20310', 'Practical', 1,
 'Software Testing: bug finding, test case/scenario derivation, Selenium WebDriver, JUnit, Cucumber BDD. OR Mobile App Dev: Android Studio programs (calculator, unit converter, SQLite, camera, media player). OR IoT: Raspberry Pi/Arduino programs (GPIO, temperature sensor, IR sensor, camera, stepper motor, traffic signal). OR Soft Computing: logic gates, fuzzy set operations, perceptron, genetic algorithm, ANN with backpropagation. (30 Hrs)',
 10),

-- ======================================================
-- SEMESTER IV  (Total Credits: 26)
-- Source: SGB Amravati University Notification No.139/2021
-- ======================================================
(4, 'Industry Project / Internship / Start-up',        'MCA20401', 'Project',   18,
 'Students opt one of: (1) Industrial Project – software development project assigned by registered industry/organization, with completion certificate. (2) Internship – placement in industry/organization with stipend (via direct apply or Internshala/AICTE). (3) Start-up – institute-recognized startup with mentor/guide support, business proposal and registration required. All must submit complete Project Report before final examination. Duration: 6 Months.',
 1),

(4, 'Seminar',                                         'MCA20402', 'Project',   6,
 'Institute assigns mentor/guide. Student submits approved synopsis and seminar report. Topic may be based on new technology, case study, or success story of start-up/internship. Final presentation/examination conducted by institute. Evaluation: External 50 Marks (min 25).',
 2),

(4, 'Online Subject (choose one): MIS / Entrepreneurship Development / ERP / Research Methodology', 'MCA20403', 'Elective', 2,
 'MIS: information systems, org models, strategic planning, DSS, expert systems, functional subsystems. OR Entrepreneurship Development: entrepreneurial competence, business plan, launching small business, financing, venture capital. OR ERP: ERP structure, BPR, functional modules, implementation lifecycle, e-commerce integration, SAP/Oracle tools. OR Research Methodology: research process, hypothesis, research design, data interpretation, paper writing, plagiarism, LaTeX, Zotero/Mendeley. (24 Hrs each)',
 3);

-- Enquiries Table
CREATE TABLE IF NOT EXISTS enquiries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
