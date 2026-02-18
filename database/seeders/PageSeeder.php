<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Models\Page;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        //Page::factory(10)->create();

        // ------------------- DILG ------------------
        Page::create([
            'logo' => 'NGA-Logo/DILG.svg',
            'title' => '[Title] Department Interior and Local Government (DILG) Operation Office',
            'display_title' => 'DILG Operation Office',
            'slug' => 'NGA-dilg',
            'tagline' => '[TAGLINE]',
            'description' => 'DILG operates through the Municipal Local Government Operations Office (MLGOO). This office acts as the local arm of the DILG, directly supporting the municipal government to strengthen local governance, ensure compliance with national policies, and promote participatory, accountable, and effective public administration.

                The MLGOO is headed by the Municipal Local Government Operations Officer, who coordinates and monitors the implementation of DILG programs, projects, and policies within the municipality.

                The Department’s vision is to produce “Filipino learners who are holistically developed, equipped with 21st-century skills, and imbued with values enabling them to contribute meaningfully to nation-building.” Guided by its mission and core values of Maka-Diyos, Maka-Tao, Makakalikasan, at Makabansa, DepEd plays a central role in shaping the country’s future through education.',

            'mission' => '[Mission] To deliver credible, transparent, and accessible elections through the effective and efficient implementation of electoral laws and the use of appropriate technology, ensuring the sovereign will of the Filipino people is expressed through the ballot.',
            'vision' => '[Vision] To be the leading electoral management body in Asia, recognized for excellence in democratic governance and electoral integrity, contributing to the strengthening of democracy in the Philippines.',
            'services_offered' => [
                [
                    'icon' => '/icons/scales.png',
                    'service_name' => 'Technical Assistance in Local Governance',
                    'description' => 'Engaging with residents to understand their needs and concerns.'
                ],
                [
                    'icon' => '/icons/scales.png',
                    'service_name' => 'Capacity Development and Training',
                    'description' => 'Organizing seminars, workshops, and orientation programs for LGU officials, employees, and barangay functionaries to improve governance and service delivery.'
                ],
                [
                    'icon' => '/icons/check.png',
                    'service_name' => 'Monitoring and Evaluation of LGU Performance',
                    'description' => 'Assessing compliance with national programs like the Seal of Good Local Governance (SGLG), Gender and Development (GAD), Disaster Risk Reduction and Management (DRRM), and others.'
                ],
                [
                    'icon' => '/icons/clock.png',
                    'service_name' => 'Support to Peace and Order and Public Safety Initiatives',
                    'description' => 'Coordinating and facilitating activities of the Municipal Peace and Order Council (MPOC), Municipal Anti-Drug Abuse Council (MADAC), and other special bodies.'
                ],
                [
                    'icon' => '/icons/cc.png',
                    'service_name' => 'Assistance in the Filing of Cases',
                    'description' => 'Guiding barangay officials on administrative concerns, capacity-building, and compliance with barangay governance performance standards.'
                ],
                [
                    'icon' => '/icons/questionmark.png',
                    'service_name' => 'Facilitation of Citizen Participation and Feedback Mechanisms',
                    'description' => 'Supporting mechanisms like the Barangay Assembly and ensuring community involvement in planning, budgeting, and local development programs.'
                ],
            ],
            'organization' => [
                [
                    'name' => 'PCPT Juan Dela Cruz',
                    'position' => 'Acting Chief of Police'
                ],
                [
                    'name' => 'PCPT Juan Dela Cruz',
                    'position' => 'Deputy Chief of Police'
                ],
                [
                    'name' => 'PCPT Juan Dela Cruz',
                    'position' => 'Deputy Chief of Police'
                ],
                [
                    'name' => 'PCPT Juan Dela Cruz',
                    'position' => 'Deputy Chief of Police'
                ],
                [
                    'name' => 'PCPT Juan Dela Cruz',
                    'position' => 'Police Community Affairs and Development Police Non-Commissioned Officer'
                ],
                [
                    'name' => 'PCPT Juan Dela Cruz',
                    'position' => 'Family Juvenile Gender Development Police Non-Commissioned Officer'
                ],
                [
                    'name' => 'PCPT Juan Dela Cruz',
                    'position' => 'Human Rights Affairs Officer /Provincial Plans and Program Unit Police Non-Commissioned Officer'
                ],
                [
                    'name' => 'PCPT Juan Dela Cruz',
                    'position' => 'Municipal Executive Senior Police Officer'
                ],
            ],
            'published_at' => now(),
            'status' => 'published',
        ]);

        // ------------------- BFP ------------------
        Page::create([
            'logo' => 'NGA-Logo/BFP.png',
            'title' => '[Title] Bureau of Fire Protection (BFP)',
            'display_title' => 'Municipal Fire Station',
            'slug' => 'NGA-bfp',
            'tagline' => '[TAGLINE]',
            'description' => 'The BFP is responsible for ensuring public safety through the prevention or suppression of all destructive fires on buildings, houses, and other similar structure, forests, and land transportation vehicles and equipment, ships/vessels docked at piers, wharves or anchored at major seaports, petroleum industry installations. It is also responsible for the enforcement of the Fire Code of the Philippines (PD 1185) and other related laws, conduct investigations involving fire incidents and causes thereof including the filing of appropriate complaints/cases.

            Republic Act No. 6975, or the Department of Interior and Local Government Act of 1990, took effect on January 1, 1991 and paved the way for the establishment of the Philippine National Police, BFP and Bureau of Jail Management and Penology as separate entities.',

            'mission' => '[Mission] To deliver credible, transparent, and accessible elections through the effective and efficient implementation of electoral laws and the use of appropriate technology, ensuring the sovereign will of the Filipino people is expressed through the ballot.',
            'vision' => '[Vision] To be the leading electoral management body in Asia, recognized for excellence in democratic governance and electoral integrity, contributing to the strengthening of democracy in the Philippines.',
            'services_offered' => [
                [
                    'icon' => '/icons/scales.png',
                    'service_name' => 'Issuance of Fire Safety Inspection Certificate (FSIC)',
                    'description' => 'Conducting inspections of buildings and establishments to ensure compliance with the Fire Code and issuing the necessary certificates for business permits.'
                ],
                [
                    'icon' => '/icons/scales.png',
                    'service_name' => 'Fire Safety Education and Information Campaigns',
                    'description' => 'Organizing seminars, lectures, and drills on fire prevention, evacuation procedures, and disaster preparedness for schools, offices, and communities.'
                ],
                [
                    'icon' => '/icons/check.png',
                    'service_name' => 'Fire Suppression and Emergency Response',
                    'description' => 'Responding to fire incidents, vehicular accidents, chemical spills, and other related emergencies within the municipality.'
                ],
                [
                    'icon' => '/icons/clock.png',
                    'service_name' => 'Conduct of Fire Drills and Evacuation Planning',
                    'description' => 'Assisting schools, businesses, and government offices in preparing and conducting fire and earthquake drills, and helping create evacuation plans.'
                ],
                [
                    'icon' => '/icons/cc.png',
                    'service_name' => 'Investigation of Fire Incidents',
                    'description' => 'Conducting investigations to determine the cause and origin of fire incidents and preparing official reports.'
                ],
                [
                    'icon' => '/icons/questionmark.png',
                    'service_name' => 'Issuance of Notice to Comply / Notice to Correct Violations (NTC / NTCV)',
                    'description' => 'Recommending corrective measures to establishments found non-compliant during inspections to improve fire safety and prevent hazards.'
                ],
            ],
            'organization' => [
                [
                    'name' => 'PCPT Juan Dela Cruz',
                    'position' => 'Acting Chief of Police'
                ],
                [
                    'name' => 'PCPT Juan Dela Cruz',
                    'position' => 'Deputy Chief of Police'
                ],
                [
                    'name' => 'PCPT Juan Dela Cruz',
                    'position' => 'Deputy Chief of Police'
                ],
                [
                    'name' => 'PCPT Juan Dela Cruz',
                    'position' => 'Deputy Chief of Police'
                ],
                [
                    'name' => 'PCPT Juan Dela Cruz',
                    'position' => 'Police Community Affairs and Development Police Non-Commissioned Officer'
                ],
                [
                    'name' => 'PCPT Juan Dela Cruz',
                    'position' => 'Family Juvenile Gender Development Police Non-Commissioned Officer'
                ],
                [
                    'name' => 'PCPT Juan Dela Cruz',
                    'position' => 'Human Rights Affairs Officer /Provincial Plans and Program Unit Police Non-Commissioned Officer'
                ],
                [
                    'name' => 'PCPT Juan Dela Cruz',
                    'position' => 'Municipal Executive Senior Police Officer'
                ],
            ],
            'published_at' => now(),
            'status' => 'published',
        ]);

        // ------------------- PNP ------------------
        Page::create([
            'logo' => 'NGA-Logo/PNP.png',
            'title' => '[Title] Philippine National Police (PNP)',
            'display_title' => 'Municipal Police Station',
            'slug' => 'NGA-pnp',
            'tagline' => 'To Serve and Protect',
            'description' => 'The Philippine National Police (PNP) is the national police force of the Philippines, responsible for enforcing laws, maintaining peace and order, and ensuring public safety. It investigates crimes, arrests offenders, and works to bring them to justice. The PNP also handles tasks like issuing licenses for firearms and explosives, and regulating security agencies.

            The Philippine National Police Academy (PNPA) was established on August 26, 1977, to provide education and training for police, jail, and fire services in the Philippines.

            The Department’s vision is to produce “Filipino learners who are holistically developed, equipped with 21st-century skills, and imbued with values enabling them to contribute meaningfully to nation-building.” Guided by its mission and core values of Maka-Diyos, Maka-Tao, Makakalikasan, at Makabansa, DepEd plays a central role in shaping the country’s future through education.',

            'mission' => '[Mission] To deliver credible, transparent, and accessible elections through the effective and efficient implementation of electoral laws and the use of appropriate technology, ensuring the sovereign will of the Filipino people is expressed through the ballot.',
            'vision' => '[Vision] To be the leading electoral management body in Asia, recognized for excellence in democratic governance and electoral integrity, contributing to the strengthening of democracy in the Philippines.',
            'services_offered' => [
                [
                    'icon' => '/icons/scales.png',
                    'service_name' => 'Issuance of Police Clearance',
                    'description' => 'Used for employment, business requirements, travel, and other legal purposes.'
                ],
                [
                    'icon' => '/icons/scales.png',
                    'service_name' => 'Blotter and Complaint Recording',
                    'description' => 'Receiving and documenting reports of crimes, incidents, or disputes brought by the public.'
                ],
                [
                    'icon' => '/icons/check.png',
                    'service_name' => 'Security Assistance and Police Visibility',
                    'description' => 'Deployment of police officers for community events, fiestas, and other gatherings to ensure peace and order.'
                ],
                [
                    'icon' => '/icons/clock.png',
                    'service_name' => 'Conduct of Community Outreach and Crime Prevention Seminars',
                    'description' => 'Organizing lectures and programs on anti-drug campaigns, crime prevention tips, and safety education.'
                ],
                [
                    'icon' => '/icons/cc.png',
                    'service_name' => 'Assistance in the Filing of Cases',
                    'description' => 'Helping victims and complainants prepare and file necessary documents and evidence for legal action.'
                ],
                [
                    'icon' => '/icons/questionmark.png',
                    'service_name' => 'Lost Items and Document Certification / Endorsement',
                    'description' => 'Issuing certifications for reported lost IDs, licenses, or other documents needed for replacement or legal purposes.'
                ],
            ],
            'organization' => [
                [
                    'name' => 'PCPT Juan Dela Cruz',
                    'position' => 'Acting Chief of Police'
                ],
                [
                    'name' => 'PCPT Juan Dela Cruz',
                    'position' => 'Deputy Chief of Police'
                ],
                [
                    'name' => 'PCPT Juan Dela Cruz',
                    'position' => 'Deputy Chief of Police'
                ],
                [
                    'name' => 'PCPT Juan Dela Cruz',
                    'position' => 'Deputy Chief of Police'
                ],
                [
                    'name' => 'PCPT Juan Dela Cruz',
                    'position' => 'Police Community Affairs and Development Police Non-Commissioned Officer'
                ],
                [
                    'name' => 'PCPT Juan Dela Cruz',
                    'position' => 'Family Juvenile Gender Development Police Non-Commissioned Officer'
                ],
                [
                    'name' => 'PCPT Juan Dela Cruz',
                    'position' => 'Human Rights Affairs Officer /Provincial Plans and Program Unit Police Non-Commissioned Officer'
                ],
                [
                    'name' => 'PCPT Juan Dela Cruz',
                    'position' => 'Municipal Executive Senior Police Officer'
                ],
            ],
            'published_at' => now(),
            'status' => 'published',
        ]);

        // -------------------- COMELEC ------------------
        Page::create([
            'logo' => 'NGA-Logo/COMELEC.png',
            'title' => '[Title] Commission on Elections (COMELEC)',
            'display_title' => 'Municipal Commission on Elections',
            'slug' => 'NGA-comelec',
            'tagline' => 'To Serve and Protect',
            'description' => 'The Commission on Elections (COMELEC) is one of the three constitutional commissions of the Philippines. It was established by the 1987 Constitution to ensure free, honest, and credible elections in the country.

            COMELEC is composed of a Chairman and six Commissioners who are appointed by the President with the consent of the Commission on Appointments. The Commission serves for a term of seven years without reappointment.

            The Commission exercises administrative, quasi-judicial, and legislative powers over all matters pertaining to elections, plebiscites, initiatives, referenda, and recalls. It has exclusive jurisdiction over all contests relating to the elections, returns, and qualifications of all elective regional, provincial, and city officials.',

            'mission' => '[Mission] To deliver credible, transparent, and accessible elections through the effective and efficient implementation of electoral laws and the use of appropriate technology, ensuring the sovereign will of the Filipino people is expressed through the ballot.',
            'vision' => '[Vision] To be the leading electoral management body in Asia, recognized for excellence in democratic governance and electoral integrity, contributing to the strengthening of democracy in the Philippines.',
            'services_offered' => [
                [
                    'icon' => '/icons/scales.png',
                    'service_name' => 'Voter Registration and Updating',
                    'description' => 'Processing of voter registration applications, transfers, and reactivations for qualified Filipino citizens.'
                ],
                [
                    'icon' => '/icons/scales.png',
                    'service_name' => 'Election Administration and Support',
                    'description' => 'Conducting national and local elections, plebiscites, initiatives, referenda, and recalls.'
                ],
                [
                    'icon' => '/icons/check.png',
                    'service_name' => 'Candidate Filing and Certification',
                    'description' => 'Processing of certificates of candidacy and statements of contributions and expenditures.'
                ],
                [
                    'icon' => '/icons/clock.png',
                    'service_name' => 'Campaign Finance Monitoring',
                    'description' => 'Monitoring campaign contributions and expenditures of candidates and political parties.'
                ],
                [
                    'icon' => '/icons/cc.png',
                    'service_name' => 'Election Monitoring',
                    'description' => 'Monitoring election activities and ensuring compliance with election laws and regulations.'
                ],
                [
                    'icon' => '/icons/questionmark.png',
                    'service_name' => 'Voter Education and Information Campaigns',
                    'description' => 'Educating voters on their rights and responsibilities, and disseminating information about the electoral process.'
                ],
            ],
            'organization' => [
                [
                    'name' => 'PCPT Juan Dela Cruz',
                    'position' => 'Acting Chief of Police'
                ],
                [
                    'name' => 'PCPT Juan Dela Cruz',
                    'position' => 'Deputy Chief of Police'
                ],
                [
                    'name' => 'PCPT Juan Dela Cruz',
                    'position' => 'Deputy Chief of Police'
                ],
                [
                    'name' => 'PCPT Juan Dela Cruz',
                    'position' => 'Deputy Chief of Police'
                ],
                [
                    'name' => 'PCPT Juan Dela Cruz',
                    'position' => 'Police Community Affairs and Development Police Non-Commissioned Officer'
                ],
                [
                    'name' => 'PCPT Juan Dela Cruz',
                    'position' => 'Family Juvenile Gender Development Police Non-Commissioned Officer'
                ],
                [
                    'name' => 'PCPT Juan Dela Cruz',
                    'position' => 'Human Rights Affairs Officer /Provincial Plans and Program Unit Police Non-Commissioned Officer'
                ],
                [
                    'name' => 'PCPT Juan Dela Cruz',
                    'position' => 'Municipal Executive Senior Police Officer'
                ],
            ],
            'published_at' => now(),
            'status' => 'published',
        ]);
    }
}
