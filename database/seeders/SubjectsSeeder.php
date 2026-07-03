<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;
use App\Models\Course;

class SubjectsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courses = Course::all()->keyBy('code');
        
        // BS Information Technology (BSIT) Subjects
        if (isset($courses['BSIT'])) {
            $bsitId = $courses['BSIT']->id;

            // 1st Year - 1st Semester
            $this->createSubject($bsitId, 'GEC 101', 'Understanding the Self', 1, '1st Semester');
            $this->createSubject($bsitId, 'GEC 104', 'Mathematics in the Modern World', 1, '1st Semester');
            $this->createSubject($bsitId, 'COMP 1', 'Keyboarding and Office Suite', 1, '1st Semester');
            $this->createSubject($bsitId, 'ITE 101', 'IT Fundamentals', 1, '1st Semester');
            $this->createSubject($bsitId, 'ITE 102', 'Programming 1', 1, '1st Semester');
            $this->createSubject($bsitId, 'PATH-FIT 1', 'Movement Competency Training', 1, '1st Semester');
            $this->createSubject($bsitId, 'NSTP 11', 'National Service Training Program 1 (CWTS)', 1, '1st Semester');

            // 1st Year - 2nd Semester
            $this->createSubject($bsitId, 'GEC 102', 'Purposive Communication', 1, '2nd Semester');
            $this->createSubject($bsitId, 'GEC 105', 'The Contemporary World/Peace Education', 1, '2nd Semester');
            $this->createSubject($bsitId, 'GEC 103', 'Readings in Philippine History/IP Studies', 1, '2nd Semester');
            $this->createSubject($bsitId, 'ITE 103', 'Introduction to Computing', 1, '2nd Semester');
            $this->createSubject($bsitId, 'ITE 104', 'Programming 2', 1, '2nd Semester');
            $this->createSubject($bsitId, 'ITE 105', 'Discrete Mathematics', 1, '2nd Semester');
            $this->createSubject($bsitId, 'PATH-FIT', 'Fitness Training', 1, '2nd Semester');
            $this->createSubject($bsitId, 'NSTP 12', 'National Service Training Program 2 (CWTS)', 1, '2nd Semester');

            // 2nd Year - 1st Semester
            $this->createSubject($bsitId, 'GEC 107', 'Art Appreciation', 2, '1st Semester');
            $this->createSubject($bsitId, 'GEC 106', 'Science, Technology and Society', 2, '1st Semester');
            $this->createSubject($bsitId, 'GEC 109', 'Ethics', 2, '1st Semester');
            $this->createSubject($bsitId, 'GEC ELEC 110', 'Gender and Society', 2, '1st Semester');
            $this->createSubject($bsitId, 'ITE 201', 'Object-Oriented Programming', 2, '1st Semester');
            $this->createSubject($bsitId, 'ITE 202', 'Data Structures and Algorithm', 2, '1st Semester');
            $this->createSubject($bsitId, 'ITE 203', 'Networking 1', 2, '1st Semester');
            $this->createSubject($bsitId, 'PATH-FIT 3', 'Dance', 2, '1st Semester');

            // 2nd Year - 2nd Semester
            $this->createSubject($bsitId, 'GEC 108', "Rizal's life, Works and Writings", 2, '2nd Semester');
            $this->createSubject($bsitId, 'GEC ELEC 111', 'Living in the IT Era', 2, '2nd Semester');
            $this->createSubject($bsitId, 'GEC ELEC 112', 'Reading Visual Arts', 2, '2nd Semester');
            $this->createSubject($bsitId, 'ITE 204', 'Information Management', 2, '2nd Semester');
            $this->createSubject($bsitId, 'ITE 205', 'Platform Technologies', 2, '2nd Semester');
            $this->createSubject($bsitId, 'ITE 206', 'Networking 2', 2, '2nd Semester');
            $this->createSubject($bsitId, 'ITE 207', 'Intro to Human Computer Interaction', 2, '2nd Semester');
            $this->createSubject($bsitId, 'PATH-FIT 4', 'Martial Arts and Sports', 2, '2nd Semester');

            // 3rd Year - 1st Semester
            $this->createSubject($bsitId, 'FILIPINO 1', 'Wika at Kultura sa Mapayangang Lipunan', 3, '1st Semester');
            $this->createSubject($bsitId, 'GEC 116', 'Contemporary and Popular Literature', 3, '1st Semester');
            $this->createSubject($bsitId, 'ITE 301', 'Quantitative Methods (Modeling & Simulation)', 3, '1st Semester');
            $this->createSubject($bsitId, 'ITE 302', 'Database Management System', 3, '1st Semester');
            $this->createSubject($bsitId, 'ITE 303', 'Information Assurance and Security 1', 3, '1st Semester');
            $this->createSubject($bsitId, 'ITE 304', 'Integrative Programming and Technologies 1', 3, '1st Semester');
            $this->createSubject($bsitId, 'ITE 312', 'Event Driven Programming', 3, '1st Semester');
            $this->createSubject($bsitId, 'ITE 313', 'Web System and Technologies', 3, '1st Semester');

            // 3rd Year - 2nd Semester
            $this->createSubject($bsitId, 'FILIPINO 2', 'Ekokritisismo at Pagpapahalaga sa Kalikasan', 3, '2nd Semester');
            $this->createSubject($bsitId, 'ITE 305', 'Information Assurance and Security 2', 3, '2nd Semester');
            $this->createSubject($bsitId, 'ITE 306', 'Integrative Programming and Technologies 2', 3, '2nd Semester');
            $this->createSubject($bsitId, 'ITE 307', 'System Integration and Architecture 1', 3, '2nd Semester');
            $this->createSubject($bsitId, 'ITE 308', 'Social and Professional Issues', 3, '2nd Semester');
            $this->createSubject($bsitId, 'ITE 314', 'IT Elective 1 - Project Management', 3, '2nd Semester');
            $this->createSubject($bsitId, 'ITE 315', 'IT Elective 2 - Multimedia', 3, '2nd Semester');
            $this->createSubject($bsitId, 'ITE 316', 'IT Elective 3 - Internet of Things', 3, '2nd Semester');

            // 4th Year - 1st Semester
            $this->createSubject($bsitId, 'FILIPINO 3', 'Mga Anyo ng Kontemporaryong Panitikang Pilipino', 4, '1st Semester');
            $this->createSubject($bsitId, 'VAL ED 01', 'Career Development and Work Values', 4, '1st Semester');
            $this->createSubject($bsitId, 'ITE 401', 'Capstone Project and Research 2', 4, '1st Semester');
            $this->createSubject($bsitId, 'ITE 402', 'Applications Development and Emerging Technologies', 4, '1st Semester');
            $this->createSubject($bsitId, 'ITE 403', 'System Administration and Maintenance', 4, '1st Semester');
            $this->createSubject($bsitId, 'ITE 404', 'IT Elective 4 - Artificial Intelligence', 4, '1st Semester');
            $this->createSubject($bsitId, 'ITE 405', 'IT Elective 5 - Technopreneurship', 4, '1st Semester');
            $this->createSubject($bsitId, 'ITE 406', 'IT Elective 6 - Cloud Computing', 4, '1st Semester');

            // 4th Year - 2nd Semester
            $this->createSubject($bsitId, 'INTERNSHIP', 'On-the-Job Training (590 hours)', 4, '2nd Semester');
        }
        
        // BS Criminology (BSCRIM) Subjects
        if (isset($courses['BSCRIM'])) {
            $bscrimId = $courses['BSCRIM']->id;
            
            // 1st Year Subjects
            $this->createSubject($bscrimId, 'CRIM101', 'Introduction to Criminology', 1, '1st Semester', 'Fundamentals of criminology');
            $this->createSubject($bscrimId, 'CRIM102', 'Criminal Law', 1, '1st Semester', 'Basic criminal law principles');
            $this->createSubject($bscrimId, 'CRIM103', 'Human Behavior and Victimology', 1, '1st Semester', 'Understanding criminal behavior');
            $this->createSubject($bscrimId, 'CRIM104', 'Juvenile Delinquency', 1, '2nd Semester', 'Youth crime and prevention');
            $this->createSubject($bscrimId, 'CRIM105', 'Criminal Investigation', 1, '2nd Semester', 'Investigation techniques');
            $this->createSubject($bscrimId, 'CRIM106', 'Crime Detection and Investigation', 1, '2nd Semester', 'Forensic investigation methods');
            
            // 2nd Year Subjects
            $this->createSubject($bscrimId, 'CRIM201', 'Law Enforcement Administration', 2, '1st Semester', 'Police organization and management');
            $this->createSubject($bscrimId, 'CRIM202', 'Forensic Chemistry', 2, '1st Semester', 'Chemical analysis in forensics');
            $this->createSubject($bscrimId, 'CRIM203', 'Criminalistics', 2, '1st Semester', 'Scientific crime detection');
            $this->createSubject($bscrimId, 'CRIM204', 'Traffic Management and Accident Investigation', 2, '2nd Semester', 'Traffic law enforcement');
            $this->createSubject($bscrimId, 'CRIM205', 'Police Patrol Operations', 2, '2nd Semester', 'Patrol procedures and tactics');
            $this->createSubject($bscrimId, 'CRIM206', 'Criminal Procedure', 2, '2nd Semester', 'Legal procedures in criminal cases');
            
            // 3rd Year Subjects
            $this->createSubject($bscrimId, 'CRIM301', 'Forensic Photography', 3, '1st Semester', 'Crime scene photography');
            $this->createSubject($bscrimId, 'CRIM302', 'Fire Technology and Arson Investigation', 3, '1st Semester', 'Fire investigation techniques');
            $this->createSubject($bscrimId, 'CRIM303', 'Drug Education and Vice Control', 3, '1st Semester', 'Drug abuse prevention');
            $this->createSubject($bscrimId, 'CRIM304', 'Criminal Sociology', 3, '2nd Semester', 'Social aspects of crime');
            $this->createSubject($bscrimId, 'CRIM305', 'Comparative Police System', 3, '2nd Semester', 'International policing systems');
            $this->createSubject($bscrimId, 'CRIM306', 'Criminal Evidence', 3, '2nd Semester', 'Rules of evidence');
            
            // 4th Year Subjects
            $this->createSubject($bscrimId, 'CRIM401', 'Criminology Research Methods', 4, '1st Semester', 'Research in criminology');
            $this->createSubject($bscrimId, 'CRIM402', 'Criminology Internship', 4, '1st Semester', 'Field training program');
            $this->createSubject($bscrimId, 'CRIM403', 'Thesis Writing', 4, '2nd Semester', 'Capstone research project');
            $this->createSubject($bscrimId, 'CRIM404', 'Correctional Administration', 4, '2nd Semester', 'Prison and correctional systems');
        }
        
        // BS Business Administration (BSBA) Subjects
        if (isset($courses['BSBA'])) {
            $bsbaId = $courses['BSBA']->id;
            
            // 1st Year Subjects
            $this->createSubject($bsbaId, 'BA101', 'Introduction to Business', 1, '1st Semester', 'Fundamentals of business');
            $this->createSubject($bsbaId, 'BA102', 'Principles of Management', 1, '1st Semester', 'Management theories and practices');
            $this->createSubject($bsbaId, 'BA103', 'Business Mathematics', 1, '1st Semester', 'Mathematical applications in business');
            $this->createSubject($bsbaId, 'BA104', 'Business Communication', 1, '2nd Semester', 'Effective business communication');
            $this->createSubject($bsbaId, 'BA105', 'Principles of Marketing', 1, '2nd Semester', 'Marketing fundamentals');
            $this->createSubject($bsbaId, 'BA106', 'Business Statistics', 1, '2nd Semester', 'Statistical analysis for business');
            
            // 2nd Year Subjects
            $this->createSubject($bsbaId, 'BA201', 'Financial Accounting', 2, '1st Semester', 'Accounting principles');
            $this->createSubject($bsbaId, 'BA202', 'Human Resource Management', 2, '1st Semester', 'HR principles and practices');
            $this->createSubject($bsbaId, 'BA203', 'Operations Management', 2, '1st Semester', 'Production and operations');
            $this->createSubject($bsbaId, 'BA204', 'Managerial Accounting', 2, '2nd Semester', 'Cost accounting and budgeting');
            $this->createSubject($bsbaId, 'BA205', 'Business Law', 2, '2nd Semester', 'Legal aspects of business');
            $this->createSubject($bsbaId, 'BA206', 'Organizational Behavior', 2, '2nd Semester', 'Human behavior in organizations');
            
            // 3rd Year Subjects
            $this->createSubject($bsbaId, 'BA301', 'Financial Management', 3, '1st Semester', 'Corporate finance');
            $this->createSubject($bsbaId, 'BA302', 'Strategic Management', 3, '1st Semester', 'Business strategy formulation');
            $this->createSubject($bsbaId, 'BA303', 'Entrepreneurship', 3, '1st Semester', 'Starting and managing businesses');
            $this->createSubject($bsbaId, 'BA304', 'International Business', 3, '2nd Semester', 'Global business environment');
            $this->createSubject($bsbaId, 'BA305', 'Business Research Methods', 3, '2nd Semester', 'Research in business');
            $this->createSubject($bsbaId, 'BA306', 'E-Commerce', 3, '2nd Semester', 'Electronic business');
            
            // 4th Year Subjects
            $this->createSubject($bsbaId, 'BA401', 'Business Ethics and Social Responsibility', 4, '1st Semester', 'Ethical business practices');
            $this->createSubject($bsbaId, 'BA402', 'Business Internship', 4, '1st Semester', 'Industry training');
            $this->createSubject($bsbaId, 'BA403', 'Thesis Writing', 4, '2nd Semester', 'Capstone research project');
            $this->createSubject($bsbaId, 'BA404', 'Business Policy and Strategy', 4, '2nd Semester', 'Strategic business planning');
        }
        
        // BS Education (BSED) Subjects
        if (isset($courses['BSED'])) {
            $bsedId = $courses['BSED']->id;
            
            // 1st Year Subjects
            $this->createSubject($bsedId, 'ED101', 'Introduction to Education', 1, '1st Semester', 'Foundations of education');
            $this->createSubject($bsedId, 'ED102', 'Child and Adolescent Development', 1, '1st Semester', 'Developmental psychology');
            $this->createSubject($bsedId, 'ED103', 'Teaching Profession', 1, '1st Semester', 'Professional teaching standards');
            $this->createSubject($bsedId, 'ED104', 'Principles of Teaching', 1, '2nd Semester', 'Teaching methodologies');
            $this->createSubject($bsedId, 'ED105', 'Educational Technology', 1, '2nd Semester', 'Technology in education');
            $this->createSubject($bsedId, 'ED106', 'Social Dimensions of Education', 1, '2nd Semester', 'Education and society');
            
            // 2nd Year Subjects
            $this->createSubject($bsedId, 'ED201', 'Assessment of Learning', 2, '1st Semester', 'Educational assessment');
            $this->createSubject($bsedId, 'ED202', 'Curriculum Development', 2, '1st Semester', 'Curriculum design');
            $this->createSubject($bsedId, 'ED203', 'Facilitating Learning', 2, '1st Semester', 'Learning facilitation');
            $this->createSubject($bsedId, 'ED204', 'Field Study 1', 2, '2nd Semester', 'Observation of teaching');
            $this->createSubject($bsedId, 'ED205', 'Special Topics in Education', 2, '2nd Semester', 'Current issues in education');
            $this->createSubject($bsedId, 'ED206', 'Research in Education', 2, '2nd Semester', 'Educational research methods');
            
            // 3rd Year Subjects
            $this->createSubject($bsedId, 'ED301', 'Methods of Teaching', 3, '1st Semester', 'Teaching strategies');
            $this->createSubject($bsedId, 'ED302', 'Field Study 2', 3, '1st Semester', 'Participation in teaching');
            $this->createSubject($bsedId, 'ED303', 'Classroom Management', 3, '1st Semester', 'Managing classroom environment');
            $this->createSubject($bsedId, 'ED304', 'Student Teaching 1', 3, '2nd Semester', 'Teaching practicum');
            $this->createSubject($bsedId, 'ED305', 'Educational Planning', 3, '2nd Semester', 'Planning educational programs');
            $this->createSubject($bsedId, 'ED306', 'Action Research', 3, '2nd Semester', 'Classroom-based research');
            
            // 4th Year Subjects
            $this->createSubject($bsedId, 'ED401', 'Student Teaching 2', 4, '1st Semester', 'Extended teaching practicum');
            $this->createSubject($bsedId, 'ED402', 'Thesis Writing', 4, '1st Semester', 'Capstone research project');
            $this->createSubject($bsedId, 'ED403', 'Professional Development', 4, '2nd Semester', 'Teacher professional growth');
            $this->createSubject($bsedId, 'ED404', 'Educational Leadership', 4, '2nd Semester', 'Leadership in education');
        }
        
        // CHTM (Hospitality and Tourism Management) Subjects
        if (isset($courses['CHTM'])) {
            $chtmId = $courses['CHTM']->id;
            
            // 1st Year Subjects
            $this->createSubject($chtmId, 'HTM101', 'Introduction to Hospitality Industry', 1, '1st Semester', 'Overview of hospitality sector');
            $this->createSubject($chtmId, 'HTM102', 'Food and Beverage Service', 1, '1st Semester', 'F&B service operations');
            $this->createSubject($chtmId, 'HTM103', 'Tourism Principles and Practices', 1, '1st Semester', 'Fundamentals of tourism');
            $this->createSubject($chtmId, 'HTM104', 'Housekeeping Operations', 1, '2nd Semester', 'Hotel housekeeping');
            $this->createSubject($chtmId, 'HTM105', 'Front Office Operations', 1, '2nd Semester', 'Hotel front desk management');
            $this->createSubject($chtmId, 'HTM106', 'Culinary Arts Fundamentals', 1, '2nd Semester', 'Basic cooking techniques');
            
            // 2nd Year Subjects
            $this->createSubject($chtmId, 'HTM201', 'Hotel Operations Management', 2, '1st Semester', 'Hotel management principles');
            $this->createSubject($chtmId, 'HTM202', 'Travel and Tour Operations', 2, '1st Semester', 'Travel agency operations');
            $this->createSubject($chtmId, 'HTM203', 'Event Management', 2, '1st Semester', 'Planning and managing events');
            $this->createSubject($chtmId, 'HTM204', 'Restaurant Management', 2, '2nd Semester', 'Restaurant operations');
            $this->createSubject($chtmId, 'HTM205', 'Tourism Marketing', 2, '2nd Semester', 'Marketing in tourism');
            $this->createSubject($chtmId, 'HTM206', 'Cost Control in Hospitality', 2, '2nd Semester', 'Financial management in hospitality');
            
            // 3rd Year Subjects
            $this->createSubject($chtmId, 'HTM301', 'Resort and Recreation Management', 3, '1st Semester', 'Resort operations');
            $this->createSubject($chtmId, 'HTM302', 'Hospitality Law', 3, '1st Semester', 'Legal aspects of hospitality');
            $this->createSubject($chtmId, 'HTM303', 'Sustainable Tourism', 3, '1st Semester', 'Eco-tourism and sustainability');
            $this->createSubject($chtmId, 'HTM304', 'Catering Management', 3, '2nd Semester', 'Catering operations');
            $this->createSubject($chtmId, 'HTM305', 'International Tourism', 3, '2nd Semester', 'Global tourism industry');
            $this->createSubject($chtmId, 'HTM306', 'Hospitality Research Methods', 3, '2nd Semester', 'Research in hospitality');
            
            // 4th Year Subjects
            $this->createSubject($chtmId, 'HTM401', 'Hospitality Internship', 4, '1st Semester', 'Industry training');
            $this->createSubject($chtmId, 'HTM402', 'Strategic Management in Hospitality', 4, '1st Semester', 'Strategic planning');
            $this->createSubject($chtmId, 'HTM403', 'Thesis Writing', 4, '2nd Semester', 'Capstone research project');
            $this->createSubject($chtmId, 'HTM404', 'Entrepreneurship in Hospitality', 4, '2nd Semester', 'Starting hospitality businesses');
        }
    }
    
    private function createSubject($courseId, $code, $name, $yearLevel, $semester, $description = null)
    {
        Subject::updateOrCreate(
            ['code' => $code],
            [
                'course_id' => $courseId,
                'name' => $name,
                'year_level' => $yearLevel,
                'semester' => $semester,
                'description' => $description,
            ]
        );
    }
}
