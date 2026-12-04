<?php
/**
 * Script d'initialisation et de peuplement de la base SQLite (data/musee.sqlite).
 * À exécuter en ligne de commande : php database/seed.php
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/db.php';

$pdo = getDb();

// 1. Création des tables à partir du fichier schema.sql
$schemaPath = __DIR__ . '/schema.sql';
if (!is_file($schemaPath)) {
    fwrite(STDERR, "Erreur : fichier schema.sql introuvable.\n");
    exit(1);
}

$schemaSql = file_get_contents($schemaPath);
$pdo->exec($schemaSql);

// 2. Réinitialisation propre dans une transaction pour permettre de relancer le seed sans doublons
$pdo->beginTransaction();

try {
    $pdo->exec('DELETE FROM questions');
    $pdo->exec('DELETE FROM oeuvres');
    $pdo->exec('DELETE FROM messages');
    $pdo->exec('DELETE FROM salles');
    // Remise à zéro des compteurs AUTO_INCREMENT SQLite si la table sqlite_sequence existe
    $pdo->exec("DELETE FROM sqlite_sequence WHERE name IN ('salles', 'oeuvres', 'messages', 'questions')");

    // --- Données des 8 salles du musée ---
    $salles = [
        [
            'slug' => 'ai-robotics',
            'titre' => 'Artificial Intelligence & Robotics',
            'sous_titre' => 'From Deep Learning Sparks to Ethical Co-Pilot Systems',
            'description' => 'Stepping inside the Obsidian Neural Pavilion, visitors trace how neural architectures evolved from narrow pattern recognition into transparent, assistive collaborators.',
            'image' => 'room-ai-robotics.jpg',
            'ordre' => 1,
        ],
        [
            'slug' => 'medicine-health',
            'titre' => 'Medicine & Human Health',
            'sous_titre' => 'Rewriting Vulnerability into Longevity',
            'description' => 'A serene vitrine gallery illuminated in clinical cyan and gold, chronicling the transition from reactive treatment to cellular repair and preventive global care.',
            'image' => 'room-medicine-health.jpg',
            'ordre' => 2,
        ],
        [
            'slug' => 'space-exploration',
            'titre' => 'Space Exploration',
            'sous_titre' => 'The Orbital Commons and Beyond',
            'description' => "Suspended under cosmic spotlights, precision models chart humanity's expansion from reusable Earth-orbit boosters to sustainable lunar and Martian research outposts.",
            'image' => 'room-space-exploration.jpg',
            'ordre' => 3,
        ],
        [
            'slug' => 'environmental-innovation',
            'titre' => 'Environmental Innovation',
            'sous_titre' => 'Repairing the Living Biosphere',
            'description' => 'Surrounded by bioluminescent aquatic installations, this hall explores the technologies and ecological treaties that turned extraction into planetary regeneration.',
            'image' => 'room-environment-energy.jpg',
            'ordre' => 4,
        ],
        [
            'slug' => 'transportation-cities',
            'titre' => 'Transportation & Smart Cities',
            'sous_titre' => 'The Quiet, Breathable Metropolis',
            'description' => 'Architectural cross-sections reveal how concrete heat islands became porous sponge cities stitched together by autonomous rail and shared mobility.',
            'image' => 'room-transport-cities.jpg',
            'ordre' => 5,
        ],
        [
            'slug' => 'energy-sustainability',
            'titre' => 'Energy & Sustainability',
            'sous_titre' => 'Abundant Clean Power for Every Community',
            'description' => 'From plummeting solar costs in the 2010s to simulated 2040s micro-fusion grids, this gallery examines how energy equity reshaped geopolitics and daily dignity.',
            'image' => 'room-environment-energy.jpg',
            'ordre' => 6,
        ],
        [
            'slug' => 'science-discoveries',
            'titre' => 'Science & Human Discoveries',
            'sous_titre' => 'Listening to the Universe, Decoding Life',
            'description' => 'Interferometers, protein-folding models, and optical archives show how basic curiosity unlocked answers centuries in the making.',
            'image' => 'room-science-society.jpg',
            'ordre' => 7,
        ],
        [
            'slug' => 'human-culture-society',
            'titre' => 'Human Culture & Society',
            'sous_titre' => 'Memory, Heritage, and Collective Imagination',
            'description' => 'A contemplative hall celebrating open knowledge, multilingual preservation, and digital civic assemblies that kept technology human-centered.',
            'image' => 'room-science-society.jpg',
            'ordre' => 8,
        ],
    ];

    $stmtSalle = $pdo->prepare(
        'INSERT INTO salles (slug, titre, sous_titre, description, image, ordre)
         VALUES (:slug, :titre, :sous_titre, :description, :image, :ordre)'
    );

    // Correspondance slug => id pour lier ensuite les oeuvres et les questions
    $salleIds = [];
    foreach ($salles as $salle) {
        $stmtSalle->execute([
            ':slug' => $salle['slug'],
            ':titre' => $salle['titre'],
            ':sous_titre' => $salle['sous_titre'],
            ':description' => $salle['description'],
            ':image' => $salle['image'],
            ':ordre' => $salle['ordre'],
        ]);
        $salleIds[$salle['slug']] = (int) $pdo->lastInsertId();
    }

    // --- Données des 24 oeuvres (3 par salle : faits réels 2006-2025 et scénarios fictifs 2026-2046) ---
    $oeuvres = [
        // Salle 1 : ai-robotics
        [
            'salle' => 'ai-robotics',
            'annee' => 2017,
            'nom' => 'Transformer Neural Architecture',
            'description' => 'The self-attention neural architecture that unlocked modern language, vision, and multimodal reasoning.',
            'impact' => 'Catalyzed global breakthroughs in translation, scientific literature synthesis, protein modeling, and assistive software.',
            'ethique' => 'Raised urgent debates around energy consumption, data provenance, copyright, and algorithmic bias.',
            'recit_2046' => 'In 2046 archives, the 2017 attention paper is displayed beside tactile Braille-translating glasses worn by students worldwide—reminding visitors that raw scale only mattered once societies demanded transparent, multilingual access.',
            'est_reelle' => 1,
        ],
        [
            'salle' => 'ai-robotics',
            'annee' => 2029,
            'nom' => 'Neuro-Tactile Prosthetic Limbs',
            'description' => 'Imagined 2029 scenario: lightweight robotic prosthetics with bidirectional sensory skin restoring fine touch.',
            'impact' => 'In this fictional 2046 future, over four million musicians, surgeons, and elders regain intuitive dexterity without invasive brain implants.',
            'ethique' => 'Requires strict open-hardware standards so repairability and software updates never trap patients behind proprietary subscriptions.',
            'recit_2046' => 'Elena, a 58-year-old luthier in Lyon, tunes a cedar cello in 2046 using her left prosthetic hand—feeling the subtle vibration of the string through an open-source tactile firmware maintained by a global cooperative.',
            'est_reelle' => 0,
        ],
        [
            'salle' => 'ai-robotics',
            'annee' => 2038,
            'nom' => 'Civic AI Transparency Ledger',
            'description' => 'Imagined 2038 scenario: verifiable public audit trails for AI systems used in healthcare, justice, and transit.',
            'impact' => 'Restored democratic accountability to automated infrastructure while protecting personal privacy through zero-knowledge proofs.',
            'ethique' => 'Over-reliance on audit scores can create false confidence unless paired with human appeal boards and diverse oversight.',
            'recit_2046' => 'At the 2046 Museum Pavilion, visitors test a replica municipal kiosk from Copenhagen where every transit reroute displays a plain-language civic justification in under a second.',
            'est_reelle' => 0,
        ],

        // Salle 2 : medicine-health
        [
            'salle' => 'medicine-health',
            'annee' => 2012,
            'nom' => 'CRISPR-Cas9 Precision Gene Editing',
            'description' => 'Programmable molecular scissors enabling targeted edits to DNA sequences across living organisms.',
            'impact' => 'Transformed biomedical research and led to the first approved CRISPR-based therapies for inherited blood disorders.',
            'ethique' => 'Demands rigorous international bioethics treaties against non-therapeutic germline enhancement and unequal pricing.',
            'recit_2046' => 'Displayed under warm gold light in 2046, the original pipettes sit beside stories of clinics in West Africa and South Asia that turned rare-disease cures into public health programs.',
            'est_reelle' => 1,
        ],
        [
            'salle' => 'medicine-health',
            'annee' => 2020,
            'nom' => 'Programmable mRNA Therapeutics',
            'description' => 'Rapidly adaptable messenger RNA platforms instructing human cells to build safe immune defenses.',
            'impact' => 'Saved millions of lives during the COVID-19 pandemic and opened personalized immunotherapy pipelines against cancers.',
            'ethique' => 'Highlighted global cold-chain inequities and the critical need for regional manufacturing sovereignty.',
            'recit_2046' => 'In 2046, modular tabletop mRNA printers at regional hospitals trace their lineage directly to the emergency breakthroughs of 2020–2021.',
            'est_reelle' => 1,
        ],
        [
            'salle' => 'medicine-health',
            'annee' => 2041,
            'nom' => 'Autologous Bioprinted Organ Scaffolds',
            'description' => 'Imagined 2041 scenario: patient-derived cellular 3D printing eliminating transplant waiting lists and rejection.',
            'impact' => 'In this fictional 2046 horizon, waitlists for elective kidney and liver grafts drop by 80% across participating public health networks.',
            'ethique' => 'Raises ethical questions on equitable access, biological safety monitoring, and preventing commercial organ tiers.',
            'recit_2046' => "In 2046, 14-year-old Mateo bikes along Lisbon's riverfront six months after receiving a bioprinted renal patch grown from his own skin cells—no daily anti-rejection pills required.",
            'est_reelle' => 0,
        ],

        // Salle 3 : space-exploration
        [
            'salle' => 'space-exploration',
            'annee' => 2015,
            'nom' => 'Reusable Vertical-Landing Orbital Boosters',
            'description' => 'Propulsive booster recovery that turned single-use rockets into repeatable orbital ferries.',
            'impact' => 'Slashed launch costs per kilogram, democratizing university CubeSats, climate monitoring constellations, and lunar cargo.',
            'ethique' => 'Accelerated low-Earth orbit congestion, creating urgent imperatives for debris mitigation and dark-sky preservation.',
            'recit_2046' => "In the 2046 Space Vault, scorched titanium grid fins from the 2010s hang beside sleek orbital tug blueprints that keep Earth's skies debris-free.",
            'est_reelle' => 1,
        ],
        [
            'salle' => 'space-exploration',
            'annee' => 2021,
            'nom' => 'James Webb Infrared Observatory',
            'description' => 'Gold-coated segmented space telescope peering into the earliest galaxies and exoplanet atmospheres.',
            'impact' => 'Redefined cosmology, revealed early galaxy formation, and detected atmospheric molecules on exoplanets.',
            'ethique' => 'Demonstrated how multi-decade international scientific collaboration sustains ambitious curiosity.',
            'recit_2046' => "Children visiting the 2046 museum trace JWST's hexagonal golden petals alongside newer 2040s interferometers searching nearby biosignatures.",
            'est_reelle' => 1,
        ],
        [
            'salle' => 'space-exploration',
            'annee' => 2039,
            'nom' => 'Selene Lunar Regolith Closed-Loop Habitat',
            'description' => 'Imagined 2039 scenario: 3D-sintered lunar lava-tube research station recycling 99% of water and air.',
            'impact' => 'Enables permanent international polar research teams studying solar physics, low-gravity medicine, and closed-loop Earth agriculture.',
            'ethique' => 'Requires strong planetary protection treaties so celestial bodies remain scientific commons rather than contested extraction zones.',
            'recit_2046' => 'On Lunar Day 1,400 in 2046, botanist Dr. Amara Osei harvests dwarf tomatoes inside Lava Vault B—sending closed-loop soil microbiome lessons back to arid farms in the Sahel.',
            'est_reelle' => 0,
        ],

        // Salle 4 : environmental-innovation
        [
            'salle' => 'environmental-innovation',
            'annee' => 2022,
            'nom' => 'Autonomous Solar Ocean Plastic Harvesters',
            'description' => 'Marine cleanup arrays and river-mouth interceptors capturing drifting plastics before they become microplastics.',
            'impact' => 'Inspired global river-interception treaties and proved scalable pelagic plastic recovery is technically viable.',
            'ethique' => 'Cleanup alone fails without upstream packaging reduction and producer-responsibility laws.',
            'recit_2046' => 'In 2046, recycled ocean-gyre polymers form the structural benches of this very gallery—monuments to the decade rivers were finally sealed against waste.',
            'est_reelle' => 1,
        ],
        [
            'salle' => 'environmental-innovation',
            'annee' => 2034,
            'nom' => 'Ocean-Alkalinity & Basalt Carbon Mineralization',
            'description' => 'Imagined 2034 scenario: accelerated mineralization locking captured CO2 permanently inside volcanic basalt rock.',
            'impact' => 'In this fictional 2046 scenario, distributed coastal mineralization hubs safely draw down legacy gigatons without leaking reservoirs.',
            'ethique' => 'Must never serve as an excuse to delay fossil fuel phase-outs, and demands strict marine ecosystem monitoring.',
            'recit_2046' => 'Visitors touch a core sample from Iceland and Kenya in 2046: dark volcanic stone veined with white chalk—captured twentieth-century smoke turned quietly back into Earth.',
            'est_reelle' => 0,
        ],
        [
            'salle' => 'environmental-innovation',
            'annee' => 2043,
            'nom' => 'Thermotolerant Coral Micro-Reef Networks',
            'description' => 'Imagined 2043 scenario: probiotic-assisted reef seeding restoring coastal biodiversity and storm buffers.',
            'impact' => 'Rebuilds fish nurseries and natural wave attenuation across Pacific, Caribbean, and Indian Ocean archipelagos.',
            'ethique' => 'Requires careful ecological governance to preserve wild genetic diversity rather than monoculture reefs.',
            'recit_2046' => 'In 2046, coastal students in Fiji pilot underwater reef-tending drones during school field weeks, watching parrotfish return to lagoons silent since 2024.',
            'est_reelle' => 0,
        ],

        // Salle 5 : transportation-cities
        [
            'salle' => 'transportation-cities',
            'annee' => 2023,
            'nom' => 'Biophilic Sponge-City Infrastructure',
            'description' => 'Permeable urban wetlands, green roofs, and bioswales turning flash floods into cool groundwater reserves.',
            'impact' => 'Reduced flood damages and lowered neighborhood summer temperatures by several degrees in pioneering cities.',
            'ethique' => 'Requires equitable zoning so climate-cooled green corridors reach working-class districts, not only affluent downtowns.',
            'recit_2046' => 'In 2046, Paris, Singapore, and Medellín showcase their 2020s–2040s transformations from concrete corridors into shaded urban forests where rain feeds neighborhood aquifers.',
            'est_reelle' => 1,
        ],
        [
            'salle' => 'transportation-cities',
            'annee' => 2036,
            'nom' => 'Continental Low-Energy Maglev Spine',
            'description' => 'Imagined 2036 scenario: superconducting regional maglev lines replacing short-haul regional flights.',
            'impact' => 'In this fictional 2046 network, cross-border trips take under two hours on 100% renewable electricity, reviving mid-sized towns.',
            'ethique' => 'High capital costs require transparent public-transit bonds and protection of surrounding wildlife migration corridors.',
            'recit_2046' => 'A commuter board from 2046 shows seamless night-train and maglev transfers linking Madrid, Lyon, and Milan—turning airport tarmac into community solar orchards.',
            'est_reelle' => 0,
        ],
        [
            'salle' => 'transportation-cities',
            'annee' => 2040,
            'nom' => 'Participatory Urban Climate Twins',
            'description' => 'Imagined 2040 scenario: neighborhood-governed 3D city simulations for transit, shade, and energy sharing.',
            'impact' => 'Empowered residents to convert surplus parking lanes into micro-clinics, shaded bike boulevards, and elder-friendly plazas.',
            'ethique' => 'Sensor networks must strictly anonymize pedestrian movement to prevent municipal surveillance creep.',
            'recit_2046' => 'At the 2046 exhibition, visitors adjust a live neighborhood twin and watch simulated summer pavement temperatures drop as canopy trees replace asphalt.',
            'est_reelle' => 0,
        ],

        // Salle 6 : energy-sustainability
        [
            'salle' => 'energy-sustainability',
            'annee' => 2024,
            'nom' => 'Perovskite-Silicon Tandem Solar Cells',
            'description' => 'Dual-layer photovoltaics harvesting a broader spectrum of sunlight at efficiencies surpassing 30%.',
            'impact' => 'Accelerated clean electricity deployment across rooftops, agrivoltaic farms, and portable off-grid clinics.',
            'ethique' => 'Required solving long-term moisture stability and replacing trace lead compounds with benign alternatives.',
            'recit_2046' => 'By 2046, semi-transparent tandem glass facades power entire hospital wings while letting natural daylight warm indoor courtyards.',
            'est_reelle' => 1,
        ],
        [
            'salle' => 'energy-sustainability',
            'annee' => 2031,
            'nom' => 'Earth-Abundant Iron-Air & Sodium Grid Storage',
            'description' => 'Imagined 2031 scenario: multi-day utility storage built from salt, iron, and water—free of rare conflict minerals.',
            'impact' => 'Stabilized 24/7 renewable microgrids across rural islands, agricultural cooperatives, and industrial parks.',
            'ethique' => 'End-of-life electrolyte recycling must remain mandatory as gigawatt-hour installations scale globally.',
            'recit_2046' => 'In 2046, an entire coastal town in Senegal runs cleanly through three overcast monsoon days on a modular sodium-iron bank assembled by local technicians.',
            'est_reelle' => 0,
        ],
        [
            'salle' => 'energy-sustainability',
            'annee' => 2044,
            'nom' => 'Modular High-Field Compact Fusion Pilot',
            'description' => 'Imagined 2044 scenario: net-positive steady-state stellarator reactors delivering dispatchable zero-carbon heat.',
            'impact' => 'In this fictional 2046 milestone, the first coastal fusion-desalination plants deliver both baseload electricity and freshwater.',
            'ethique' => 'High engineering complexity means fusion complements—never replaces—rapid solar, wind, and efficiency deployment.',
            'recit_2046' => 'Visitors peer into a full-scale glowing copper-and-steel magnet coil segment from the 2044 Wendelstein-Pacific pilot, humming silently as an emblem of patient science.',
            'est_reelle' => 0,
        ],

        // Salle 7 : science-discoveries
        [
            'salle' => 'science-discoveries',
            'annee' => 2015,
            'nom' => 'LIGO Gravitational-Wave Detection',
            'description' => "Laser interferometers measuring spacetime ripples a fraction of a proton's width from colliding black holes.",
            'impact' => "Opened gravitational-wave astronomy, confirming Einstein's century-old prediction and unveiling heavy-element origins.",
            'ethique' => 'Demanded astonishing vibration isolation and sustained multi-decade public funding for pure curiosity.',
            'recit_2046' => 'In 2046, school groups listen to converted audio chirps of colliding neutron stars—remembering that listening quietly to the cosmos expands human humility.',
            'est_reelle' => 1,
        ],
        [
            'salle' => 'science-discoveries',
            'annee' => 2020,
            'nom' => 'AI Protein Folding Atlas',
            'description' => 'Deep-learning prediction of 3D protein shapes from amino acid sequences across known biology.',
            'impact' => 'Accelerated enzyme design for plastic degradation, neglected tropical disease drugs, and structural biology.',
            'ethique' => 'Dual-use biosecurity screening remains essential so protein design tools serve health rather than pathogen engineering.',
            'recit_2046' => 'In the 2046 Science Sanctuary, a kinetic crystal sculpture morphs through folding trajectories that once took supercomputers months to approximate.',
            'est_reelle' => 1,
        ],
        [
            'salle' => 'science-discoveries',
            'annee' => 2037,
            'nom' => 'Quantum Diamond Cellular Biosensors',
            'description' => 'Imagined 2037 scenario: nanoscale diamond defect sensors reading single-cell magnetic and thermal signals.',
            'impact' => 'Revealed early-stage neurodegenerative stress and battery degradation years before macroscopic failure.',
            'ethique' => 'Requires strict genomic and biometric data ownership laws so sub-cellular diagnostics belong solely to patients.',
            'recit_2046' => 'In 2046, a handheld optical wand scans leaf chlorosis in minutes, bridging quantum mechanics with regenerative farming.',
            'est_reelle' => 0,
        ],

        // Salle 8 : human-culture-society
        [
            'salle' => 'human-culture-society',
            'annee' => 2018,
            'nom' => 'Global Open Science & Multilingual Commons',
            'description' => 'Open-access repositories, citizen-science observatories, and community encyclopedias democratizing discovery.',
            'impact' => 'Accelerated pandemic response, biodiversity tracking, and equitable STEM education across every continent.',
            'ethique' => 'Sustaining peer-review rigor and combating synthetic misinformation requires active civic stewardship.',
            'recit_2046' => 'In 2046, an interactive wall displays real-time open papers translated simultaneously into 140 languages, including endangered regional dialects.',
            'est_reelle' => 1,
        ],
        [
            'salle' => 'human-culture-society',
            'annee' => 2033,
            'nom' => 'Living Indigenous & Endangered Language Vaults',
            'description' => 'Imagined 2033 scenario: community-owned voice, gesture, and ecological-knowledge archives preserving linguistic diversity.',
            'impact' => 'In this fictional 2046 archive, youth revitalize ancestral songs, ecological calendars, and oral histories on their own terms.',
            'ethique' => 'Cultural sovereignty laws ensure communities retain full veto power over commercial dataset reuse.',
            'recit_2046' => 'Visitors slip on acoustic headphones in 2046 to hear a grandmother in Oaxaca and her granddaughter co-narrating cloud-forest medicinal names.',
            'est_reelle' => 0,
        ],
        [
            'salle' => 'human-culture-society',
            'annee' => 2045,
            'nom' => 'Global Youth & Citizens Future Assemblies',
            'description' => 'Imagined 2045 scenario: sortition-based digital-physical assemblies co-designing 20-year technological charters.',
            'impact' => 'Produced the fictional 2045 Intergenerational Accord, embedding long-term ecological rights into municipal budgets.',
            'ethique' => 'Success depends on paid civic leave, accessible translation, and protection against algorithmic astroturfing.',
            'recit_2046' => "Inside the 2046 closing rotunda, visitors read signatures from 10,000 everyday citizens who drafted humanity's next forty-year charter—inviting each visitor to add their own commitment.",
            'est_reelle' => 0,
        ],
    ];

    $stmtOeuvre = $pdo->prepare(
        'INSERT INTO oeuvres (salle_id, annee, nom, description, impact, ethique, recit_2046, est_reelle)
         VALUES (:salle_id, :annee, :nom, :description, :impact, :ethique, :recit_2046, :est_reelle)'
    );

    foreach ($oeuvres as $oeuvre) {
        $stmtOeuvre->execute([
            ':salle_id' => $salleIds[$oeuvre['salle']],
            ':annee' => $oeuvre['annee'],
            ':nom' => $oeuvre['nom'],
            ':description' => $oeuvre['description'],
            ':impact' => $oeuvre['impact'],
            ':ethique' => $oeuvre['ethique'],
            ':recit_2046' => $oeuvre['recit_2046'],
            ':est_reelle' => $oeuvre['est_reelle'],
        ]);
    }

    // --- Données des 9 questions de quiz (4 choix réels + explication + salle_id) ---
    $questions = [
        // Quiz Salle 1 : ai-robotics
        [
            'salle' => 'ai-robotics',
            'question' => 'Which 2017 architecture enabled parallel self-attention across long sequences?',
            'choix_a' => 'Transformer Architecture',
            'choix_b' => 'Vacuum Tube Logic',
            'choix_c' => 'Punched Card Loops',
            'choix_d' => 'Analog Perceptron',
            'bonne_reponse' => 'A',
            'explication' => 'The 2017 Transformer paper introduced parallel self-attention, powering modern multimodal AI.',
        ],
        [
            'salle' => 'ai-robotics',
            'question' => "In the museum's fictional 2038 Civic AI Transparency Ledger scenario, how is trust strengthened?",
            'choix_a' => 'By hiding algorithms completely',
            'choix_b' => 'By providing verifiable counterfactual explanations and appeal boards',
            'choix_c' => 'By removing human oversight',
            'choix_d' => 'By charging citizens per query',
            'bonne_reponse' => 'B',
            'explication' => 'Transparency requires inspectable reasoning alongside human appeal mechanisms.',
        ],
        [
            'salle' => 'ai-robotics',
            'question' => 'What ethical risk accompanies neuro-tactile prosthetics in the 2046 gallery?',
            'choix_a' => 'Excessive gravity',
            'choix_b' => 'Proprietary firmware lock-in trapping patients',
            'choix_c' => 'Too much sunlight',
            'choix_d' => 'Lack of ocean coral',
            'bonne_reponse' => 'B',
            'explication' => 'Open-hardware and open-firmware standards protect patients from vendor abandonment.',
        ],

        // Quiz Salle 2 : medicine-health
        [
            'salle' => 'medicine-health',
            'question' => 'Which 2012 discovery gave scientists programmable RNA-guided molecular scissors?',
            'choix_a' => 'CRISPR-Cas9',
            'choix_b' => 'Steam Sterilization',
            'choix_c' => 'Penicillin Mold',
            'choix_d' => 'X-Ray Tubes',
            'bonne_reponse' => 'A',
            'explication' => 'CRISPR-Cas9 enabled targeted genome editing and led to approved inherited blood disorder therapies.',
        ],
        [
            'salle' => 'medicine-health',
            'question' => 'Why does the fictional 2041 Autologous Bioprinted Organ scenario reduce rejection?',
            'choix_a' => 'It uses steel frames',
            'choix_b' => "It prints tissue from the patient's own reprogrammed cells",
            'choix_c' => 'It skips vascular channels',
            'choix_d' => 'It stores organs in orbit',
            'bonne_reponse' => 'B',
            'explication' => "Patient-derived cells match the recipient's immune profile, reducing dependence on immunosuppressants.",
        ],

        // Quiz Salle 3 : space-exploration
        [
            'salle' => 'space-exploration',
            'question' => 'At which orbital location does the James Webb Space Telescope operate?',
            'choix_a' => 'Low Earth Orbit',
            'choix_b' => 'Sun-Earth Lagrange Point L2',
            'choix_c' => 'Martian Equator',
            'choix_d' => 'Lunar South Pole',
            'bonne_reponse' => 'B',
            'explication' => 'JWST orbits around the Sun-Earth L2 point roughly 1.5 million km from Earth.',
        ],
        [
            'salle' => 'space-exploration',
            'question' => "In the museum's fictional basalt mineralization scenario, what happens to captured CO2?",
            'choix_a' => 'It evaporates back next week',
            'choix_b' => 'It reacts underground with basalt to become solid carbonate stone',
            'choix_c' => 'It is dumped in landfills',
            'choix_d' => 'It turns into plastic',
            'bonne_reponse' => 'B',
            'explication' => 'Mineralization locks carbon permanently as stable carbonate rock inside volcanic basalt.',
        ],

        // Quiz Salle 4 : environmental-innovation
        [
            'salle' => 'environmental-innovation',
            'question' => 'Why does the museum pair ocean plastic harvesters with upstream packaging laws?',
            'choix_a' => 'Harvesters alone cannot stop continuous river inflows',
            'choix_b' => 'Plastic floats indefinitely without currents',
            'choix_c' => 'Rivers produce solar panels',
            'choix_d' => 'Harvesters require coal',
            'bonne_reponse' => 'A',
            'explication' => 'Stopping plastic at river mouths and reducing single-use production is essential alongside ocean cleanup.',
        ],
        [
            'salle' => 'environmental-innovation',
            'question' => 'In the Hall of Human Impact, how are 2026–2046 figures labeled?',
            'choix_a' => 'As guaranteed historical facts',
            'choix_b' => 'Explicitly as fictional/simulated projections',
            'choix_c' => 'As financial stock tips',
            'choix_d' => 'Unlabeled guesses',
            'bonne_reponse' => 'B',
            'explication' => 'HUMANITY 2046 clearly distinguishes 2006–2025 observed facts from 2026–2046 simulated scenarios.',
        ],
    ];

    $stmtQuestion = $pdo->prepare(
        'INSERT INTO questions (salle_id, question, choix_a, choix_b, choix_c, choix_d, bonne_reponse, explication)
         VALUES (:salle_id, :question, :choix_a, :choix_b, :choix_c, :choix_d, :bonne_reponse, :explication)'
    );

    foreach ($questions as $q) {
        $stmtQuestion->execute([
            ':salle_id' => $salleIds[$q['salle']],
            ':question' => $q['question'],
            ':choix_a' => $q['choix_a'],
            ':choix_b' => $q['choix_b'],
            ':choix_c' => $q['choix_c'],
            ':choix_d' => $q['choix_d'],
            ':bonne_reponse' => $q['bonne_reponse'],
            ':explication' => $q['explication'],
        ]);
    }

    // --- Messages initiaux du livre d'or (capsule temporelle) ---
    $messages = [
        [
            'pseudo' => 'Lina M. — Lyon',
            'message' => 'I hope by 2046 our grandchildren swim in rivers clean enough to drink from, and remember our generation not for what we broke, but for what we repaired together.',
            'created_at' => '2026-12-03 20:15:00',
        ],
        [
            'pseudo' => 'Tariq A. — Tunis',
            'message' => 'May the medical breakthroughs of the next twenty years belong to rural clinics as quickly as major capitals. Curiosity only shines when shared.',
            'created_at' => '2026-12-03 21:05:00',
        ],
        [
            'pseudo' => 'Sora K. — Kyoto',
            'message' => 'Teach our machines to amplify human empathy, preserve endangered voices, and protect the quiet beauty of unhurried craftsmanship.',
            'created_at' => '2026-12-03 22:30:00',
        ],
    ];

    $stmtMessage = $pdo->prepare(
        'INSERT INTO messages (pseudo, message, created_at)
         VALUES (:pseudo, :message, :created_at)'
    );

    foreach ($messages as $m) {
        $stmtMessage->execute([
            ':pseudo' => $m['pseudo'],
            ':message' => $m['message'],
            ':created_at' => $m['created_at'],
        ]);
    }

    $pdo->commit();

    echo "Base initialisée avec succès dans data/musee.sqlite :\n";
    echo '- ' . count($salles) . " salles\n";
    echo '- ' . count($oeuvres) . " oeuvres\n";
    echo '- ' . count($questions) . " questions\n";
    echo '- ' . count($messages) . " messages\n";
} catch (Throwable $e) {
    $pdo->rollBack();
    fwrite(STDERR, 'Erreur lors du seed : ' . $e->getMessage() . "\n");
    exit(1);
}
