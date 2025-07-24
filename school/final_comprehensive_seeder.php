<?php

// Final Comprehensive Question Paper Seeder
// Exact format: MCQ (14) + Short Answer I (10) + Short Answer II (10) + Essay (4) = 38 questions per paper

$host = 'localhost';
$username = 'root';
$password = '';
$database = 'school';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$database", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "🎯 Connected to database successfully!\n";
} catch(PDOException $e) {
    die("❌ Connection failed: " . $e->getMessage() . "\n");
}

// Get existing IDs
$schoolIds = $pdo->query("SELECT id FROM schools")->fetchAll(PDO::FETCH_COLUMN);
$userIds = $pdo->query("SELECT id FROM users LIMIT 20")->fetchAll(PDO::FETCH_COLUMN);

if (empty($schoolIds) || empty($userIds)) {
    die("❌ Error: No schools or users found in database.\n");
}

echo "📚 Creating comprehensive question papers...\n";
echo "📋 Format: MCQ (14) + Short Answer I (10) + Short Answer II (10) + Essay (4) = 38 questions per paper\n";
echo "🎓 Subjects: Mathematics, Physics, Chemistry, Biology, English\n";
echo "📖 Standards: 9, 10, 11, 12\n\n";

// All subjects with comprehensive question banks
$questionBank = [
    'Mathematics' => [
        'mcq' => [
            ['q' => 'What is the value of x in 3x + 9 = 24?', 'a' => '5', 'b' => '7', 'c' => '8', 'd' => '6', 'ans' => 'A'],
            ['q' => 'What is the area of a triangle with base 10cm and height 8cm?', 'a' => '40 cm²', 'b' => '80 cm²', 'c' => '18 cm²', 'd' => '48 cm²', 'ans' => 'A'],
            ['q' => 'What is the value of log₁₀(100)?', 'a' => '2', 'b' => '10', 'c' => '1', 'd' => '100', 'ans' => 'A'],
            ['q' => 'What is the slope of the line y = 3x + 5?', 'a' => '3', 'b' => '5', 'c' => '8', 'd' => '15', 'ans' => 'A'],
            ['q' => 'What is 30% of 150?', 'a' => '45', 'b' => '50', 'c' => '40', 'd' => '35', 'ans' => 'A'],
            ['q' => 'What is the next term in the sequence: 2, 6, 18, 54, ...?', 'a' => '162', 'b' => '108', 'c' => '216', 'd' => '72', 'ans' => 'A'],
            ['q' => 'What is the value of cos(60°)?', 'a' => '1/2', 'b' => '√3/2', 'c' => '1', 'd' => '0', 'ans' => 'A'],
            ['q' => 'What is the discriminant of x² - 4x + 4 = 0?', 'a' => '0', 'b' => '4', 'c' => '16', 'd' => '-4', 'ans' => 'A'],
            ['q' => 'What is the sum of first 5 natural numbers?', 'a' => '15', 'b' => '10', 'c' => '20', 'd' => '25', 'ans' => 'A'],
            ['q' => 'What is the value of 2³ × 2²?', 'a' => '32', 'b' => '16', 'c' => '64', 'd' => '8', 'ans' => 'A'],
            ['q' => 'What is the reciprocal of 3/4?', 'a' => '4/3', 'b' => '3/4', 'c' => '7/4', 'd' => '1/4', 'ans' => 'A'],
            ['q' => 'What is the median of 3, 7, 9, 12, 15?', 'a' => '9', 'b' => '7', 'c' => '12', 'd' => '10', 'ans' => 'A'],
            ['q' => 'What is the value of √(64)?', 'a' => '8', 'b' => '6', 'c' => '4', 'd' => '32', 'ans' => 'A'],
            ['q' => 'What is 5! (5 factorial)?', 'a' => '120', 'b' => '25', 'c' => '15', 'd' => '100', 'ans' => 'A'],
            ['q' => 'What is the value of |−7|?', 'a' => '7', 'b' => '-7', 'c' => '0', 'd' => '14', 'ans' => 'A']
        ],
        'short1' => [
            'Solve the linear equation: 4x - 7 = 21',
            'Find the area of a circle with radius 5 cm (use π = 3.14)',
            'Calculate the compound interest on ₹2000 for 3 years at 8% per annum',
            'Find the mean of the data: 12, 15, 18, 20, 25',
            'Convert the decimal 0.625 to a fraction',
            'Find the perimeter of a rectangle with length 15 cm and width 8 cm',
            'Solve for y: 2y + 5 = 3y - 4',
            'Find the volume of a cylinder with radius 3 cm and height 7 cm',
            'Calculate the simple interest on ₹1500 for 4 years at 6% per annum',
            'Find the range of the data: 8, 12, 15, 9, 20, 6'
        ],
        'short2' => [
            'Prove that the angles opposite to equal sides of a triangle are equal',
            'Derive the quadratic formula from the general quadratic equation ax² + bx + c = 0',
            'Find the equation of a line passing through points (2, 3) and (4, 7)',
            'Solve the system of equations: 3x + 2y = 12 and x - y = 1',
            'Prove that the sum of first n natural numbers is n(n+1)/2',
            'Find the coordinates of the centroid of triangle with vertices (1,2), (3,4), (5,6)',
            'Explain the relationship between arithmetic mean and geometric mean',
            'Derive the formula for the sum of an arithmetic progression',
            'Find the equation of the circle with center (3, 4) and radius 5',
            'Prove that √3 is an irrational number'
        ],
        'essay' => [
            'Explain the concept of differentiation in calculus. Derive the derivatives of basic functions and solve practical problems.',
            'Discuss the applications of trigonometry in real-life situations. Include examples from navigation, architecture, and physics.',
            'Explain coordinate geometry comprehensively. Derive distance formula, section formula, and area of triangle using coordinates.',
            'Describe probability theory and its applications. Explain conditional probability, Bayes theorem, and solve complex problems.'
        ]
    ],
    'Physics' => [
        'mcq' => [
            ['q' => 'What is the SI unit of electric charge?', 'a' => 'Coulomb', 'b' => 'Ampere', 'c' => 'Volt', 'd' => 'Ohm', 'ans' => 'A'],
            ['q' => 'What is the velocity of electromagnetic waves in vacuum?', 'a' => '3×10⁸ m/s', 'b' => '3×10⁶ m/s', 'c' => '3×10¹⁰ m/s', 'd' => '3×10⁴ m/s', 'ans' => 'A'],
            ['q' => 'What is the unit of magnetic field?', 'a' => 'Tesla', 'b' => 'Weber', 'c' => 'Henry', 'd' => 'Gauss', 'ans' => 'A'],
            ['q' => 'What is the formula for gravitational force?', 'a' => 'F = Gm₁m₂/r²', 'b' => 'F = ma', 'c' => 'F = kx', 'd' => 'F = qE', 'ans' => 'A'],
            ['q' => 'What is the unit of capacitance?', 'a' => 'Farad', 'b' => 'Henry', 'c' => 'Ohm', 'd' => 'Weber', 'ans' => 'A'],
            ['q' => 'What is the escape velocity from Earth?', 'a' => '11.2 km/s', 'b' => '9.8 km/s', 'c' => '7.9 km/s', 'd' => '15.0 km/s', 'ans' => 'A'],
            ['q' => 'What is the unit of inductance?', 'a' => 'Henry', 'b' => 'Farad', 'c' => 'Tesla', 'd' => 'Weber', 'ans' => 'A'],
            ['q' => 'What is the critical angle for total internal reflection in glass?', 'a' => '42°', 'b' => '30°', 'c' => '60°', 'd' => '90°', 'ans' => 'A'],
            ['q' => 'What is the unit of radioactivity?', 'a' => 'Becquerel', 'b' => 'Curie', 'c' => 'Roentgen', 'd' => 'Gray', 'ans' => 'A'],
            ['q' => 'What is the work function of a metal?', 'a' => 'Minimum energy to remove electron', 'b' => 'Maximum energy', 'c' => 'Kinetic energy', 'd' => 'Potential energy', 'ans' => 'A'],
            ['q' => 'What is the unit of electric field?', 'a' => 'N/C', 'b' => 'V/m', 'c' => 'Both A and B', 'd' => 'J/C', 'ans' => 'C'],
            ['q' => 'What is the principle of superposition?', 'a' => 'Waves add algebraically', 'b' => 'Waves cancel', 'c' => 'Waves multiply', 'd' => 'Waves divide', 'ans' => 'A'],
            ['q' => 'What is the unit of momentum?', 'a' => 'kg⋅m/s', 'b' => 'N⋅s', 'c' => 'Both A and B', 'd' => 'J/s', 'ans' => 'C'],
            ['q' => 'What is the Planck constant value?', 'a' => '6.626×10⁻³⁴ J⋅s', 'b' => '6.626×10⁻²⁴ J⋅s', 'c' => '6.626×10⁻¹⁴ J⋅s', 'd' => '6.626×10⁻⁴ J⋅s', 'ans' => 'A'],
            ['q' => 'What is the unit of angular momentum?', 'a' => 'kg⋅m²/s', 'b' => 'kg⋅m/s²', 'c' => 'N⋅m⋅s', 'd' => 'J⋅s', 'ans' => 'A']
        ],
        'short1' => [
            'Define electric field and electric potential. State their relationship.',
            'Explain the working principle of a galvanometer.',
            'State and explain Lenz\'s law of electromagnetic induction.',
            'Define magnetic flux and magnetic field intensity.',
            'Explain the concept of drift velocity in conductors.',
            'State the laws of photoelectric effect.',
            'Define capacitance and explain factors affecting it.',
            'Explain the working of a step-up transformer.',
            'Define refractive index and critical angle.',
            'State Newton\'s laws of motion with examples.'
        ],
        'short2' => [
            'Derive the expression for electric field due to a point charge.',
            'Explain the construction and working of a moving coil galvanometer.',
            'Derive the expression for motional EMF in a conductor.',
            'Explain the principle and working of a cyclotron.',
            'Derive the relation between electric field and potential.',
            'Explain the working principle of a nuclear reactor.',
            'Derive the expression for energy stored in a capacitor.',
            'Explain the phenomenon of interference of light waves.',
            'Derive the lens maker\'s formula for a thin lens.',
            'Explain the working principle of a laser.'
        ],
        'essay' => [
            'Explain electromagnetic induction comprehensively. Derive Faraday\'s laws and discuss their applications in generators and transformers.',
            'Discuss the dual nature of matter and radiation. Explain de Broglie hypothesis, photoelectric effect, and Compton scattering.',
            'Explain the structure of atom according to Bohr\'s model. Discuss energy levels, spectral series, and limitations of the model.',
            'Describe alternating current circuits. Analyze LCR circuits, resonance, power factor, and AC generator working principle.'
        ]
    ],
    'Chemistry' => [
        'mcq' => [
            ['q' => 'What is the molecular formula of benzene?', 'a' => 'C₆H₆', 'b' => 'C₆H₁₂', 'c' => 'C₆H₁₄', 'd' => 'C₆H₁₀', 'ans' => 'A'],
            ['q' => 'What is the oxidation state of Cr in K₂Cr₂O₇?', 'a' => '+6', 'b' => '+3', 'c' => '+7', 'd' => '+4', 'ans' => 'A'],
            ['q' => 'What is the hybridization of carbon in methane?', 'a' => 'sp³', 'b' => 'sp²', 'c' => 'sp', 'd' => 'sp³d', 'ans' => 'A'],
            ['q' => 'What is the IUPAC name of CH₃CH₂OH?', 'a' => 'Ethanol', 'b' => 'Methanol', 'c' => 'Propanol', 'd' => 'Butanol', 'ans' => 'A'],
            ['q' => 'What is the bond angle in ammonia (NH₃)?', 'a' => '107°', 'b' => '109.5°', 'c' => '120°', 'd' => '90°', 'ans' => 'A'],
            ['q' => 'What is the electronic configuration of Fe³⁺?', 'a' => '[Ar] 3d⁵', 'b' => '[Ar] 3d⁶', 'c' => '[Ar] 3d⁴', 'd' => '[Ar] 3d³', 'ans' => 'A'],
            ['q' => 'What is the pH of 0.1 M HCl solution?', 'a' => '1', 'b' => '0.1', 'c' => '2', 'd' => '0', 'ans' => 'A'],
            ['q' => 'What is the coordination number of Ni in [Ni(CN)₄]²⁻?', 'a' => '4', 'b' => '6', 'c' => '2', 'd' => '8', 'ans' => 'A'],
            ['q' => 'What is the shape of SF₆ molecule?', 'a' => 'Octahedral', 'b' => 'Tetrahedral', 'c' => 'Square planar', 'd' => 'Trigonal', 'ans' => 'A'],
            ['q' => 'What is the unit of rate constant for first order reaction?', 'a' => 's⁻¹', 'b' => 'mol⁻¹s⁻¹', 'c' => 'mol s⁻¹', 'd' => 'mol⁻²s⁻¹', 'ans' => 'A'],
            ['q' => 'What is the oxidation state of S in H₂SO₄?', 'a' => '+6', 'b' => '+4', 'c' => '+2', 'd' => '-2', 'ans' => 'A'],
            ['q' => 'What is the number of σ bonds in ethene (C₂H₄)?', 'a' => '5', 'b' => '4', 'c' => '6', 'd' => '3', 'ans' => 'A'],
            ['q' => 'What is the molecular geometry of BF₃?', 'a' => 'Trigonal planar', 'b' => 'Tetrahedral', 'c' => 'Linear', 'd' => 'Bent', 'ans' => 'A'],
            ['q' => 'What is the equivalent weight of H₂SO₄?', 'a' => '49', 'b' => '98', 'c' => '32', 'd' => '18', 'ans' => 'A'],
            ['q' => 'What is the number of unpaired electrons in Mn²⁺?', 'a' => '5', 'b' => '3', 'c' => '4', 'd' => '2', 'ans' => 'A']
        ],
        'short1' => [
            'Define electronegativity and explain its periodic trend.',
            'Explain the concept of hybridization with example of methane.',
            'Define buffer solution and give one example.',
            'Explain the difference between SN1 and SN2 reactions.',
            'Define coordination number and oxidation state.',
            'Explain the concept of resonance in benzene.',
            'Define rate of reaction and factors affecting it.',
            'Explain the preparation of ammonia by Haber\'s process.',
            'Define entropy and enthalpy changes.',
            'Explain the concept of pH and pOH.'
        ],
        'short2' => [
            'Explain the molecular orbital theory for homonuclear diatomic molecules.',
            'Describe the mechanism of SN2 reaction with suitable example.',
            'Explain the concept of chemical equilibrium and Le Chatelier\'s principle.',
            'Describe the structure and bonding in coordination compounds.',
            'Explain the preparation and properties of hydrogen peroxide.',
            'Describe the extraction of iron from its ore by blast furnace method.',
            'Explain the concept of electrochemical series and its applications.',
            'Describe the structure and properties of carbohydrates.',
            'Explain the concept of aromaticity and Hückel\'s rule.',
            'Describe the preparation and properties of sulphuric acid.'
        ],
        'essay' => [
            'Explain the periodic table and periodic properties. Discuss atomic radius, ionization energy, electronegativity trends with examples.',
            'Describe chemical bonding comprehensively. Explain ionic, covalent, and metallic bonding with molecular orbital theory.',
            'Discuss organic chemistry nomenclature and reactions. Explain substitution, elimination, and addition reactions with mechanisms.',
            'Explain coordination chemistry in detail. Discuss Werner\'s theory, crystal field theory, and applications of coordination compounds.'
        ]
    ],
    'Biology' => [
        'mcq' => [
            ['q' => 'What is the powerhouse of the cell?', 'a' => 'Mitochondria', 'b' => 'Nucleus', 'c' => 'Ribosome', 'd' => 'Golgi body', 'ans' => 'A'],
            ['q' => 'What is the basic unit of heredity?', 'a' => 'Gene', 'b' => 'Chromosome', 'c' => 'DNA', 'd' => 'RNA', 'ans' => 'A'],
            ['q' => 'How many chambers does a human heart have?', 'a' => '4', 'b' => '3', 'c' => '2', 'd' => '5', 'ans' => 'A'],
            ['q' => 'What is the process of water movement in plants?', 'a' => 'Transpiration', 'b' => 'Respiration', 'c' => 'Photosynthesis', 'd' => 'Digestion', 'ans' => 'A'],
            ['q' => 'What is the scientific name of human?', 'a' => 'Homo sapiens', 'b' => 'Homo erectus', 'c' => 'Homo habilis', 'd' => 'Homo neanderthalensis', 'ans' => 'A'],
            ['q' => 'What is the normal body temperature of humans?', 'a' => '37°C', 'b' => '35°C', 'c' => '39°C', 'd' => '40°C', 'ans' => 'A'],
            ['q' => 'What is the largest organ in human body?', 'a' => 'Skin', 'b' => 'Liver', 'c' => 'Brain', 'd' => 'Heart', 'ans' => 'A'],
            ['q' => 'What is the process of cell division in somatic cells?', 'a' => 'Mitosis', 'b' => 'Meiosis', 'c' => 'Binary fission', 'd' => 'Budding', 'ans' => 'A'],
            ['q' => 'What is the green pigment in plants?', 'a' => 'Chlorophyll', 'b' => 'Carotene', 'c' => 'Xanthophyll', 'd' => 'Anthocyanin', 'ans' => 'A'],
            ['q' => 'What is the functional unit of kidney?', 'a' => 'Nephron', 'b' => 'Neuron', 'c' => 'Alveoli', 'd' => 'Villus', 'ans' => 'A'],
            ['q' => 'What is the hormone produced by pancreas?', 'a' => 'Insulin', 'b' => 'Thyroxine', 'c' => 'Adrenaline', 'd' => 'Growth hormone', 'ans' => 'A'],
            ['q' => 'What is the number of chromosomes in human somatic cells?', 'a' => '46', 'b' => '23', 'c' => '48', 'd' => '44', 'ans' => 'A'],
            ['q' => 'What is the process of formation of gametes?', 'a' => 'Gametogenesis', 'b' => 'Fertilization', 'c' => 'Embryogenesis', 'd' => 'Organogenesis', 'ans' => 'A'],
            ['q' => 'What is the study of fossils called?', 'a' => 'Paleontology', 'b' => 'Archaeology', 'c' => 'Anthropology', 'd' => 'Geology', 'ans' => 'A'],
            ['q' => 'What is the smallest unit of life?', 'a' => 'Cell', 'b' => 'Atom', 'c' => 'Molecule', 'd' => 'Tissue', 'ans' => 'A']
        ],
        'short1' => [
            'Define photosynthesis and write its overall equation.',
            'Explain the structure and function of mitochondria.',
            'Define osmosis and give one example.',
            'Explain the process of digestion in humans.',
            'Define ecosystem and its components.',
            'Explain the structure of DNA.',
            'Define respiration and its types.',
            'Explain the function of kidneys in human body.',
            'Define heredity and variation.',
            'Explain the process of blood circulation.'
        ],
        'short2' => [
            'Explain the mechanism of photosynthesis in detail.',
            'Describe the structure and function of human heart.',
            'Explain the process of protein synthesis in cells.',
            'Describe the mechanism of inheritance of traits.',
            'Explain the structure and function of human brain.',
            'Describe the process of evolution and natural selection.',
            'Explain the structure and function of human reproductive system.',
            'Describe the immune system and its components.',
            'Explain the process of cellular respiration.',
            'Describe the structure and function of human digestive system.'
        ],
        'essay' => [
            'Explain the cell theory and describe the structure and functions of different cell organelles with diagrams.',
            'Describe the process of evolution. Explain Darwin\'s theory of natural selection with examples and evidences.',
            'Explain human physiology comprehensively. Describe circulatory, respiratory, and excretory systems with their coordination.',
            'Discuss genetics and heredity. Explain Mendel\'s laws, chromosomal theory of inheritance, and genetic disorders.'
        ]
    ],
    'English' => [
        'mcq' => [
            ['q' => 'What is the plural of "child"?', 'a' => 'Children', 'b' => 'Childs', 'c' => 'Childes', 'd' => 'Childrens', 'ans' => 'A'],
            ['q' => 'Which is the correct past tense of "go"?', 'a' => 'Went', 'b' => 'Gone', 'c' => 'Goed', 'd' => 'Going', 'ans' => 'A'],
            ['q' => 'What type of word is "quickly"?', 'a' => 'Adverb', 'b' => 'Adjective', 'c' => 'Noun', 'd' => 'Verb', 'ans' => 'A'],
            ['q' => 'What is a synonym for "happy"?', 'a' => 'Joyful', 'b' => 'Sad', 'c' => 'Angry', 'd' => 'Tired', 'ans' => 'A'],
            ['q' => 'Which sentence is in passive voice?', 'a' => 'The book was read by me', 'b' => 'I read the book', 'c' => 'I am reading', 'd' => 'I will read', 'ans' => 'A'],
            ['q' => 'What is the superlative form of "good"?', 'a' => 'Best', 'b' => 'Better', 'c' => 'Gooder', 'd' => 'Goodest', 'ans' => 'A'],
            ['q' => 'What is a metaphor?', 'a' => 'Direct comparison', 'b' => 'Indirect comparison', 'c' => 'Exaggeration', 'd' => 'Sound repetition', 'ans' => 'A'],
            ['q' => 'What is the opposite of "ancient"?', 'a' => 'Modern', 'b' => 'Old', 'c' => 'Historic', 'd' => 'Traditional', 'ans' => 'A'],
            ['q' => 'What is alliteration?', 'a' => 'Repetition of initial sounds', 'b' => 'Repetition of words', 'c' => 'Rhyming words', 'd' => 'Similar meanings', 'ans' => 'A'],
            ['q' => 'What is the correct article before "university"?', 'a' => 'A', 'b' => 'An', 'c' => 'The', 'd' => 'No article', 'ans' => 'A'],
            ['q' => 'What is personification?', 'a' => 'Giving human qualities to non-human things', 'b' => 'Comparing two things', 'c' => 'Exaggerating', 'd' => 'Using symbols', 'ans' => 'A'],
            ['q' => 'What is the past participle of "write"?', 'a' => 'Written', 'b' => 'Wrote', 'c' => 'Writing', 'd' => 'Writes', 'ans' => 'A'],
            ['q' => 'What is onomatopoeia?', 'a' => 'Words that imitate sounds', 'b' => 'Rhyming words', 'c' => 'Similar sounds', 'd' => 'Repeated words', 'ans' => 'A'],
            ['q' => 'What is the correct form: "Between you and ___"?', 'a' => 'Me', 'b' => 'I', 'c' => 'Myself', 'd' => 'Mine', 'ans' => 'A'],
            ['q' => 'What is hyperbole?', 'a' => 'Exaggeration', 'b' => 'Understatement', 'c' => 'Comparison', 'd' => 'Repetition', 'ans' => 'A']
        ],
        'short1' => [
            'Define noun and give three examples with their types.',
            'Explain the difference between active and passive voice.',
            'What is a compound sentence? Give two examples.',
            'Define adjective and explain its degrees of comparison.',
            'Explain the use of articles (a, an, the) with examples.',
            'What is direct and indirect speech? Give examples.',
            'Define pronoun and explain its types.',
            'Explain the difference between "their," "there," and "they\'re."',
            'What is a preposition? Give five examples.',
            'Define verb and explain its tenses.'
        ],
        'short2' => [
            'Explain the structure of a paragraph with topic sentence, supporting details, and conclusion.',
            'Describe the elements of a short story: plot, character, setting, theme, and point of view.',
            'Explain the different types of essays: narrative, descriptive, expository, and persuasive.',
            'Describe the process of writing a formal letter with proper format and language.',
            'Explain the use of punctuation marks: comma, semicolon, colon, and apostrophe.',
            'Describe the characteristics of poetry: rhythm, rhyme, meter, and figurative language.',
            'Explain the difference between formal and informal writing styles.',
            'Describe the process of writing a research paper with citations and bibliography.',
            'Explain the elements of drama: dialogue, stage directions, acts, and scenes.',
            'Describe the techniques of effective public speaking and presentation.'
        ],
        'essay' => [
            'Explain the importance of English literature in understanding human nature and society. Discuss major literary movements and their characteristics.',
            'Describe the evolution of the English language from Old English to Modern English. Discuss the influences of other languages and cultural changes.',
            'Explain the art of creative writing. Discuss the elements of fiction, poetry, and drama with examples from famous works.',
            'Describe the role of communication skills in personal and professional success. Explain effective writing, speaking, and listening techniques.'
        ]
    ]
];

// Generate questions for all subjects
$allQuestions = [];
$totalPapers = 2; // 2 papers per subject
$subjects = array_keys($questionBank);

foreach ($subjects as $subject) {
    echo "📚 Generating question papers for $subject...\n";
    
    for ($paper = 1; $paper <= $totalPapers; $paper++) {
        $standard = [9, 10, 11, 12][array_rand([9, 10, 11, 12])];
        $schoolId = $schoolIds[array_rand($schoolIds)];
        $staffId = $userIds[array_rand($userIds)];
        
        echo "  📄 Paper $paper (Class $standard): ";
        
        // MCQ Questions (14)
        $mcqs = $questionBank[$subject]['mcq'];
        shuffle($mcqs);
        $selectedMCQs = array_slice($mcqs, 0, 14);
        
        foreach ($selectedMCQs as $mcq) {
            $allQuestions[] = [
                $schoolId, $staffId, $mcq['q'], 'MCQ', $subject, $standard,
                "$subject Chapter " . rand(1, 10), "$subject Chapter " . rand(1, 10),
                "$subject Topic " . rand(1, 5), 'easy', 1,
                rand(1, 100) <= 40 ? 'pending' : (rand(1, 100) <= 80 ? 'approved' : 'rejected'),
                $mcq['a'], $mcq['b'], $mcq['c'], $mcq['d'], $mcq['ans'], null, null,
                date('Y-m-d H:i:s', strtotime('-' . rand(1, 72) . ' hours')),
                date('Y-m-d H:i:s', strtotime('-' . rand(1, 48) . ' hours'))
            ];
        }
        
        // Short Answer I (10) - 3 marks each
        $shortI = array_slice($questionBank[$subject]['short1'], 0, 10);
        foreach ($shortI as $question) {
            $allQuestions[] = [
                $schoolId, $staffId, $question, 'Short Answer', $subject, $standard,
                "$subject Chapter " . rand(1, 10), "$subject Chapter " . rand(1, 10),
                "$subject Topic " . rand(1, 5), 'medium', 3,
                rand(1, 100) <= 40 ? 'pending' : (rand(1, 100) <= 80 ? 'approved' : 'rejected'),
                null, null, null, null, null,
                'This is a sample short answer with proper explanation and steps.',
                null, date('Y-m-d H:i:s', strtotime('-' . rand(1, 72) . ' hours')),
                date('Y-m-d H:i:s', strtotime('-' . rand(1, 48) . ' hours'))
            ];
        }
        
        // Short Answer II (10) - 5 marks each
        $shortII = array_slice($questionBank[$subject]['short2'], 0, 10);
        foreach ($shortII as $question) {
            $allQuestions[] = [
                $schoolId, $staffId, $question, 'Short Answer', $subject, $standard,
                "$subject Chapter " . rand(1, 10), "$subject Chapter " . rand(1, 10),
                "$subject Topic " . rand(1, 5), 'medium', 5,
                rand(1, 100) <= 40 ? 'pending' : (rand(1, 100) <= 80 ? 'approved' : 'rejected'),
                null, null, null, null, null,
                'This is a detailed short answer with comprehensive explanation, examples, and proper steps.',
                null, date('Y-m-d H:i:s', strtotime('-' . rand(1, 72) . ' hours')),
                date('Y-m-d H:i:s', strtotime('-' . rand(1, 48) . ' hours'))
            ];
        }
        
        // Essay Questions (4) - 10 marks each
        foreach ($questionBank[$subject]['essay'] as $question) {
            $allQuestions[] = [
                $schoolId, $staffId, $question, 'Long Answer', $subject, $standard,
                "$subject Chapter " . rand(1, 10), "$subject Chapter " . rand(1, 10),
                "$subject Topic " . rand(1, 5), 'hard', 10,
                rand(1, 100) <= 40 ? 'pending' : (rand(1, 100) <= 80 ? 'approved' : 'rejected'),
                null, null, null, null, null,
                'This is a comprehensive essay-type answer with detailed explanation, examples, diagrams, and proper conclusion.',
                null, date('Y-m-d H:i:s', strtotime('-' . rand(1, 72) . ' hours')),
                date('Y-m-d H:i:s', strtotime('-' . rand(1, 48) . ' hours'))
            ];
        }
        
        echo "✅ MCQ: 14, Short I: 10, Short II: 10, Essay: 4 (Total: 38)\n";
    }
}

echo "\n📊 Total questions generated: " . count($allQuestions) . "\n";
echo "💾 Inserting into database...\n";

// Insert questions using prepared statement
$sql = "INSERT INTO questions (
    school_id, staff_id, question_text, question_type, subject, standard, 
    chapter, chapter_name, topic_name, difficulty, marks, status, 
    option_a, option_b, option_c, option_d, correct_answer, answer, 
    admin_feedback, created_at, updated_at
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $pdo->prepare($sql);
$inserted = 0;

foreach ($allQuestions as $question) {
    try {
        $stmt->execute($question);
        $inserted++;
        
        if ($inserted % 100 == 0) {
            echo "✅ Inserted $inserted questions...\n";
        }
    } catch (PDOException $e) {
        echo "❌ Error inserting question: " . $e->getMessage() . "\n";
    }
}

echo "\n🎉 Successfully inserted $inserted questions in question paper format!\n";

// Show final statistics
$totalQuestions = $pdo->query("SELECT COUNT(*) FROM questions")->fetchColumn();
$pendingCount = $pdo->query("SELECT COUNT(*) FROM questions WHERE status = 'pending'")->fetchColumn();

echo "\n📊 Final Database Statistics:\n";
echo "📚 Total questions: $totalQuestions\n";
echo "⏳ Pending questions: $pendingCount\n";

$subjectStats = $pdo->query("
    SELECT subject, COUNT(*) as count 
    FROM questions 
    GROUP BY subject 
    ORDER BY count DESC
")->fetchAll(PDO::FETCH_ASSOC);

echo "\n📖 Questions by subject:\n";
foreach ($subjectStats as $stat) {
    echo "  • {$stat['subject']}: {$stat['count']}\n";
}

echo "\n✅ Comprehensive question paper format seeding completed!\n";
echo "📋 Format per paper: MCQ (14) + Short Answer I (10) + Short Answer II (10) + Essay (4) = 38 questions\n";
echo "🎓 Subjects covered: Mathematics, Physics, Chemistry, Biology, English\n";
echo "📚 Total new questions added: $inserted\n";
echo "🔔 Your notification system now has plenty of data to display!\n";
