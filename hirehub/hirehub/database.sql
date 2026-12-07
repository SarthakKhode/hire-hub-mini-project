CREATE TABLE users(
 id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(80) NOT NULL, email VARCHAR(120) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL, role ENUM('seeker','employer') NOT NULL DEFAULT 'seeker',
 phone VARCHAR(20), company VARCHAR(100), created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE jobs(
 id INT AUTO_INCREMENT PRIMARY KEY, employer_id INT NOT NULL, title VARCHAR(120) NOT NULL,
 company VARCHAR(100) NOT NULL, location VARCHAR(80) NOT NULL, type ENUM('Full-time','Part-time','Internship','Remote','Contract') NOT NULL,
 salary VARCHAR(50), description TEXT NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(employer_id) REFERENCES users(id) ON DELETE CASCADE);
CREATE TABLE applications(
 id INT AUTO_INCREMENT PRIMARY KEY, job_id INT NOT NULL, seeker_id INT NOT NULL, note TEXT, resume VARCHAR(255),
 status ENUM('Pending','Shortlisted','Rejected') DEFAULT 'Pending', applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 UNIQUE(job_id,seeker_id),
 FOREIGN KEY(job_id) REFERENCES jobs(id) ON DELETE CASCADE, FOREIGN KEY(seeker_id) REFERENCES users(id) ON DELETE CASCADE);
CREATE TABLE contacts(
 id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(80), email VARCHAR(120), message TEXT, sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
-- Demo employer: employer@hirehub.com / password
INSERT INTO users(name,email,password,role,company) VALUES('Demo Employer','employer@hirehub.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','employer','Aurum Technologies');
INSERT INTO jobs(employer_id,title,company,location,type,salary,description) VALUES
(1,'Senior PHP Developer','Aurum Technologies','Indore','Full-time','₹12–18 LPA','Build and scale secure PHP and MySQL platforms for premium clients. 4+ years of experience expected.'),
(1,'UI/UX Designer','Aurum Technologies','Bengaluru','Remote','₹8–12 LPA','Design refined interfaces and design systems for web products.'),
(1,'Data Analyst Intern','Aurum Technologies','Mumbai','Internship','₹25,000/month','Work with our analytics team on dashboards and reports using SQL and Excel.'),
(1,'HR Business Partner','Aurum Technologies','Pune','Full-time','₹9–14 LPA','Partner with leadership on hiring, retention and culture initiatives.'),
(1,'Frontend Engineer','Aurum Technologies','Hyderabad','Contract','₹70,000/month','Ship responsive interfaces with HTML, CSS and JavaScript.'),
(1,'Content Strategist','Aurum Technologies','Delhi','Part-time','₹30,000/month','Plan and write editorial content for our brand channels.');
