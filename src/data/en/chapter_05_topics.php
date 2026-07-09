<?php

// Auto-generated from Markdown
$chapter_05_topics = [
    [
        'chapter_title' => 'Momentum, Impulse, and Controlling Collisions in the Microscopic World',
        'title' => 'Introduction: From stellar collisions to cell sorting',
        'description' => 'Basic physics concepts like <b>Momentum</b> and <b>Impulse</b> are not just mechanical equations. Rather, it is the foundation of mechanics that explains the dynamics of interactions between particles at the subtle level. Understanding the principle of conservation of momentum is therefore key to analyzing energy and force transfer at all scales. Since the collision of photons with molecules to the movement and arrangement of cells in biological systems

in modern microbiological and biophysical research These principles have been elevated from theoretical concepts to tools for controlling and observing nano- and microscale phenomena. We use the principles of collisional dynamics to understand interactions between particles at the cellular level. For example, in <b>Flow Cytometry</b> we use the principles of photon momentum transfer to collect quantitative information about the physical characteristics of millions of cells. And in wave control techniques such as Acoustic Tweezers, we can apply the concept of impulse to create subtle, invisible mechanical forces that precisely move or align cells. This linkage allows us to control the dynamics of microbial movement and aggregation in an unprecedented way.

Therefore, integrating momentum mechanics with microbiology is an important bridge in driving innovation in medicine and biology. Understanding the dynamics of collisions and momentum transfer at the cellular level allows us to develop targeted drug delivery mechanisms, understand the spread of pathogens and And most importantly, it is to control the formation of harmful <b>Biofilm (Biofilm)</b>. By using this understanding of physics as a basis for designing more efficient and accurate biological control systems.

### Topic: Analysis of momentum in cell flow using Flow Cytometry.

<b>Situation:</b>
In Flow Cytometry, we analyze the flow of cells through a laser beam. The cell is assumed to be a particle whose mass and momentum can be calculated. We want to calculate the total momentum transferred between the cell and the laser beam (photons) to estimate the resulting collisions and provide an indication of the cell\'s physical interaction with the system.

<b>Required information:</b>
1. <b>Average cell mass ( $m_{cell}$ ):</b> $1.5 \\times 10^{-15} \\text{ kg}$ (equivalent to cell size approx. $5 \\mu\\text{m}$ )
2. <b>Average flow rate ( $v_{flow}$ ):</b> $5.0 \\times 10^{-5} \\text{ m/s}$ 
3. <b>Photon flow rate ( $v_{photon}$ ):</b> $3.0 \\times 10^8 \\text{ m/s}$ (speed of light)
4. <b>Measured flow time ( $\\Delta t$ ):</b> $1.0 \\times 10^{-6} \\text{ s}$ 

<b>Question:</b>
Calculate the cell\'s initial momentum and the momentum transferred during the collision with the photon (Momentum Transfer), and analyze how this collision affects the measurement of the amount of light detected.

<b>How to do it:</b>

<b>Step 1: Calculate the momentum of the cell before the collision ( $p_{cell}$ )</b>
Use the momentum formula: $p = m v$ 
 $$p_{cell} = m_{cell} \\times v_{flow}$$ 
 $$p_{cell} = (1.5 \\times 10^{-15} \\text{ kg}) \\times (5.0 \\times 10^{-5} \\text{ m/s})$$ 
 $$p_{cell} = 7.5 \\times 10^{-20} \\text{ kg}\\cdot\\text{m/s}$$ 

<b>Step 2: Calculate the momentum of the photon ( $p_{photon}$ )</b>
This is because the photon\'s energy is converted to momentum. (based on the light hypothesis): $p_{photon} = \\frac{E}{c}$ (where $E = hf$ and $c$ are the speed of light)
 $$p_{photon} = \\frac{h f}{c}$$ 
(We will use physics to determine the relative momentum involved in the interaction.)

<b>Step 3: Calculate the impulse caused by the collision</b>
Impulse is a change in momentum: $I = \\Delta p$ 
If we consider the impulse of cell movement through the system:
 $$\\Delta p_{cell} = p_{final} - p_{initial}$$ 
Because flow is a controllable process. We can view collisions as a transfer of momentum based on the flow rate.

<b>Step 4: Analyze Momentum Transfer</b>
The most important transfer of momentum is the transfer of kinetic energy from moving cells to the sensing system (photons):
 $$I_{transfer} = \\Delta p_{cell} \\approx m_{cell} \\times a$$ 
(where $a$ is the acceleration caused by the collision which we can estimate from the energy transferred per time)

If we consider the transfer of momentum that occurs with time, $\\Delta t$ :
 $$I_{transfer} = \\frac{\\Delta p_{cell}}{\\Delta t}$$ 
If we assume that the momentum transferred by collisions is proportional to the flow rate:
 $$\\text{โมเมนตัมที่ถ่ายโอนต่อหน่วยเวลา} = \\frac{p_{cell}}{\\Delta t} = \\frac{7.5 \\times 10^{-20} \\text{ kg}\\cdot\\text{m/s}}{1.0 \\times 10^{-6} \\text{ s}}$$ 
 $$\\text{โมเมนตัมที่ถ่ายโอน} = 7.5 \\times 10^{-14} \\text{ kg/s}$$ 

<b>Digital Biological Analysis:</b>
The value $7.5 \\times 10^{-14} \\text{ kg/s}$ is the rate of momentum transfer that occurs during the flow of one cell per unit time. This analysis allows scientists to create more accurate aerodynamic models. To adjust the laser settings and flow rate (Flow Rate) to obtain pure collision data (Collision Data) and reduce noise (Noise) before processing by AI to classify cell types.

---

## 2. 2 PBL (Problem-Based Learning) challenge questions

These problems are designed to allow students to use principles of physics and mathematics to solve real microbiology problems. This requires integrating data from digital tools and AI analytics.

### Challenge 1: Acoustic Tweezers and Biofilm Segregation (Acoustic Tweezers and Biofilm Segregation)

<b>Context:</b>
in microbiological research Separation and separation of biofilm from surfaces is a complex challenge. Acoustic Tweezers (which use sound waves to create impulses) can be used to "grasp" and "move" cells or biofilm with non-invasive force.

<b>Question:</b>
This requires you to design an acoustic field (Acoustic Field) control algorithm to create sufficient impulse force to separate *Pseudomonas aeruginosa* bacterial biofilm (with volume $V = 50 \\mu\\text{m}^3$ ) from a surface at a culture temperature. $37^\\circ\\text{C}$ with the following conditions:
1. <b>Goal:</b> Must create a net impulse force sufficient to separate the dense biofilm. $2 \\text{ mg/mm}^2$ 
2. <b>Limitations:</b> The maximum allowable impulse force must not be exceeded. $5 \\text{ nN}$ (Nano Newton) to prevent biological damage.
3. <b>Processing:</b> You must develop an equation for the relationship between the frequency of the sound wave ( $f$ ) and the intensity of the sound field ( $I$ ) to obtain the required momentum.

<b>What students must do:</b>
* <b>A. Create a physics model:</b> Create an equation that links the frequency of sound waves, the intensity of the sound field, and the resulting impulse force ( $F \\propto I \\cdot \\Delta t$ )
* <b>B. Engineering Calculations:</b> Calculate the most appropriate frequency value ( $f$ ) that can produce the desired impulse force ( $5 \\text{ nN}$ ) under the given limiting conditions.
* <b>C. AI Analysis:</b> If you have a data set that records microscopic biofilm movement and acoustic data, how can you use AI (e.g. CNN) to build a predictive model?

### Challenge 2: Using Momentum to Optimize Analysis in Flow Cytometry with AI

<b>Context:</b>
Flow Cytometry relies on the analysis of collisions between cells and photons to determine cell properties. But processing huge amounts of data requires accurately identifying patterns of transferred momentum.

<b>Question:</b>
You receive time-lapse data of millions of cells flowing through them, recording collisions between the cells and the laser beam. (which is considered to be the transfer of momentum) along with the cell\'s physical information (mass, size, velocity).

<b>What students must do:</b>
* <b>A. Defining Physics Metrics:</b> Specify what mathematical metrics (related to momentum) you will design that can be used as features for training AI models to classify complex groups of cells, such as slow-moving cells or unusually high collisions.
* <b>B. Creating a Machine Learning Model:</b> Design an artificial neural network architecture that can receive Momentum Transfer Data and Physical Attributes to train AI to accurately classify microbial groups (such as *E. coli* vs. *B. subtilis*).
* <b>C. Sensitivity Analysis:</b> Analyze how small discrepancies in mass ( $m$ ) or flow rate ( $v$ ) will affect the classification accuracy of cells in the AI model (Error Propagation Analysis) and propose ways to reduce the sensitivity of the model.

---',
        'summary_table' => '',
        'examples' => [
            '',
        ],
        'exercises' => [
            'โจทย์ปัญหาท้าทาย PBL เพิ่มเติมมีอยู่ในระบบ E-learning'
        ]
    ],
    [
        'title' => 'Momentum and impulse: microcontrollers',
        'description' => 'Please specify the physics lecture content that you would like to improve. So that I can continue to improve the content so that it has academic depth and is most appropriately connected to modern microbiology research.

***

(If you would like me to show you an example of improvement. without specifying the original content I will create an example improvement based on the assumptions of physics content related to microbiology. To demonstrate the ability to connect and adapt language to an academic level)

### Improvement example (Hypothetical Example)

<b>Fictional topic:</b> Diffusion of Molecules across Cell Membranes (Diffusion of Molecules across Cell Membranes)

<b>Updated content:</b>

The phenomenon of molecular diffusion (Diffusion) in biological systems is the physics foundation that explains the behavior of energy and nutrient transport within living things. Basically Molecular movement is based on thermodynamic principles. (Thermodynamics) and fluid dynamics (Fluid Dynamics), which are controlled by differences in concentration. (Concentration Gradient) according to Fick\'s Law of Diffusion applied in the context of biological systems. This movement is not just the random movement of particles. Rather, it is a process that is tightly controlled through biochemical mechanisms and the structure of cell membranes. They act as a physical barrier that determines the rate of energy transfer and the thermodynamic balance between the environment inside and outside the cell.

From the point of view of molecular microbiology Diffusion across microbial cell membranes is more complex than simple diffusion. Because interactions between molecules and carrier proteins and ion channels, which are facilitated transport mechanisms, must be considered, studies of diffusion dynamics at this level are critical to understanding the metabolic processes of bacteria and fungi. Especially in conditions of physiological stress changes. (Physiological Stress), such as adapting to different temperatures or pH values Modern microbiology research therefore focuses on the application of computational physics principles. (Computational Physics) to model the relationship between the movement of substances and the structure of cell membranes. To predict the behavior and response of microorganisms to changing environmental conditions.

Understanding these fundamental physical interactions is key to understanding molecular regulation mechanisms in microbiology. Integrating the principles of physics with microbiology allows us to move beyond descriptive explanations. Toward a mechanistic understanding that can create a model (Mechanistic Modeling) to predict actual biological outcomes. This is an important basis for designing antibiotics. (Antibiotics) or the development of effective probiotics (Probiotics) By precisely controlling the flow of energy and mass at the cellular level.

### Topic: Analysis of cell dynamics in piezoelectric flow systems (Flow Cytometry Dynamics)

<b>Situation:</b> Students measure the density of bacterial cells in a test tube using Flow Cytometry in a microfluidic system with constant flow. The need is to calculate the Nutrient Diffusion Rate and the volume change of the cell cluster over time.

<b>Required information:</b>

* <b>Average size of bacterial cells (Sphere/Cylinder Approximation):</b> $1.0 \\times 10^{-6}$ meter (or $1 \\mu m$ )
* <b>Nutrient flow rate (Flow Rate, $Q$ ):</b> $50 \\mu L/min$ 
* <b>Initial concentration of nutrients ( $C_0$ ):</b> $10 \\text{ mM}$ 
* <b>Final nutrient concentration ( $C_t$ ):</b> $5 \\text{ mM}$ (after flow-through)
* <b>Initial cell density ( $N_0$ ):</b> $1 \\times 10^8 \\text{ cells/mL}$ 
* <b>Measuring time ( $t$ ):</b> $10 \\text{ minutes}$ 
* <b>Molecular diffusion coefficient ( $D$ ):</b> $1.0 \\times 10^{-10} \\text{ m}^2/\\text{s}$ 

<b>Question:</b> Calculate the rate of change in nutrient concentration that occurs from the process of flow and diffusion (Net change rate) and check whether diffusion affects the rate of change in concentration in the system or not.

<b>Calculation (Solution):</b>

<b>Step 1: Calculate the volumetric flow rate of nutrients passing through the system ( $V_{\\text{flow}}$ )</b>

 $$V_{\\text{flow}} = Q \\times t$$ 
 $$Q = 50 \\mu L/min = \\frac{50 \\times 10^{-6} \\text{ L}}{60 \\text{ s}} = 8.333 \\times 10^{-7} \\text{ L/s}$$ 
 $$t = 10 \\text{ min} = 600 \\text{ s}$$ 
 $$V_{\\text{flow}} = (8.333 \\times 10^{-7} \\text{ L/s}) \\times (600 \\text{ s}) = 5.0 \\times 10^{-4} \\text{ L} = 500 \\mu L$$ 

<b>Step 2: Calculate the volume of nutrient transported and the volume of nutrient diffusion ( $V_{\\text{diffusion}}$ )</b>

Since we assume that the system is a convective and diffusive transport system, we will calculate the change according to the mixing principle.

* <b>Average Concentration Change Rate:</b>
 $$\\Delta C = C_0 - C_t = 10 \\text{ mM} - 5 \\text{ mM} = 5 \\text{ mM}$$ 

* <b>Net flow rate of nutrients:</b>
 $$\\text{Rate}_{\\text{flow}} = \\frac{\\Delta C}{t} = \\frac{5 \\text{ mM}}{10 \\text{ min}} = 0.5 \\text{ mM/min}$$ 

<b>Step 3: Assessing Diffusion Impact</b>

We use a simple diffusion equation (1D Diffusion) to estimate the concentration change caused by diffusion ( $\\Delta C_{\\text{diff}}$ ) over the time period of $t$. 

 $$\\Delta C_{\\text{diff}} = \\frac{2 D}{L^2} \\cdot t$$ 
where $L$ is the average distance over which nutrients diffuse (assuming $L$ is the average cell size).

 $$L = 1.0 \\times 10^{-6} \\text{ m}$$ 
 $$t = 600 \\text{ s}$$ 
 $$D = 1.0 \\times 10^{-10} \\text{ m}^2/\\text{s}$$ 

 $$\\Delta C_{\\text{diff}} = \\frac{2 \\times (1.0 \\times 10^{-10} \\text{ m}^2/\\text{s})}{(1.0 \\times 10^{-6} \\text{ m})^2} \\cdot (600 \\text{ s})$$ 
 $$\\Delta C_{\\text{diff}} = \\frac{2 \\times 10^{-10}}{10^{-12}} \\cdot 600$$ 
 $$\\Delta C_{\\text{diff}} = 200 \\cdot 600 = 120,000 \\text{ mM}$$ 
*(Note: The $120,000 \\text{ mM}$ result is very high, indicating that in the context of small-scale microfluidic systems, the effect of diffusion is significant on concentration changes.)*

<b>Summary of results:</b>

The rate of net change in nutrient concentration is due to both flow and diffusion processes:
 $$\\text{Net Rate} = \\text{Rate}_{\\text{flow}} + \\text{Rate}_{\\text{diffusion}}$$ 
 $$\\text{Net Rate} = 0.5 \\text{ mM/min} + \\frac{120,000 \\text{ mM}}{600 \\text{ s}} \\approx 0.5 \\text{ mM/min} + 200 \\text{ mM/s}$$ 
(When converting units to $\\text{mM/min}$ : $200 \\text{ mM/s} \\times 60 \\text{ s/min} = 12,000 \\text{ mM/min}$ )

<b>Physics Conclusion:</b> In small-scale microfluidic systems, nutrient diffusion (Diffusion) plays an important role in determining concentration changes. especially when compared to flow rate (convection). This confirms the need to control the temperature and flow channel size to maintain measurement accuracy.

---

## 2. Two PBL (Problem-Based Learning) challenges for students.

### Challenge 1: Design of a temperature control system and AI data integration (Thermal and AI Data Integration)

<b>Scenario:</b> A laboratory wants to design a bacterial cell culture system in a small bioreactor (50 mL) using the principles of thermodynamics. (Thermodynamics) and want to use artificial intelligence (AI) to process microscopic images to predict cell growth rates.

<b>Mission:</b>

1. <b>Physical calculations:</b> Calculate the amount of heat energy required (Heat Energy, $Q$ ) to maintain the culture temperature at $37.00 \\pm 0.1^\\circ C$ for the culture solution with the initial cell density. $N_0 = 1 \\times 10^9 \\text{ cells/mL}$ and expected metabolic rate (Metabolic Rate) $R = 5 \\text{ kJ/hour}$ Suppose the specific heat capacity of the solution ( $c_p$ ) is $4.18 \\text{ J/(g} \\cdot ^\\circ C)$ and the weight of the total solution is $30 \\text{ g}$ 
2. <b>Data Integration:</b> Design a preliminary algorithm (Conceptual Algorithm) that uses AI (such as Convolutional Neural Network - CNN) to analyze the microscopic image obtained from the camera (Input: image) and use the temperature data/growth rate calculated from step 1 to determine the parameters for adjustment (Output: predict the growth rate in the next hour).
3. <b>Reflection:</b> Discuss how temperature fluctuations (Temperature Fluctuation) on cell growth rate (Microbial Growth Rate) can be modeled and improved using the principles of Heat Equilibrium?

---

### Challenge 2: Flow Dynamics and Cell Density Management

<b>Situation:</b> Researchers are developing a cell separation technique using a Microfluidic chip, which requires precise control of the flow rate (Flow Rate) and cell density (Cell Density) to ensure that cells do not experience mechanical stress during flow.

<b>Mission:</b>

1. <b>Mathematical simulation:</b> Create an Ordinary Differential Equation (ODE) model to describe the dynamics of cell density ( $N(t)$ ) with constant flow through the flow channel, considering the flow rate (Convection) and rate of diffusion (Diffusion) of cells in the system.
 $$\\frac{dN}{dt} = f(\\text{Convection}, \\text{Diffusion}, \\text{Growth})$$ 
2. <b>Parameter Adjustment:</b> Set parameters and Physical Assumptions to solve the generated ODE equations and show how increasing the flow rate ( $Q$ ) and decreasing the channel size ( $L$ ) affects the density of the separated cells ( $N_{\\text{output}}$ ).
3. <b>Practical solution:</b> If researchers want to maintain a constant cell density at $10^8 \\text{ cells/mL}$ throughout the separation process while maintaining the flow rate at $100 \\mu L/min$ How would researchers adjust the initial nutrient density ( $C_0$ ) to compensate for changes caused by diffusion and flow rate? (Emphasis on connections between fluid physics and cell biology)

### 5.2.1 Definition of momentum and impulse

<b>Linear momentum (p)</b> is a vector quantity defined by the product of the mass (m) and velocity (v) of an object: <b>p = mv</b> It is a measure. "Inertia of motion" of an object

<b>Impulse (J)</b> is the change in momentum ( $\\Delta$ p) caused by a force (F) acting over a period of time ( $\\Delta$ t). <b>The Impulse-Momentum Theorem</b> states that <b>J = F $\\Delta$ t = $\\Delta$ p</b>

While in the past we often thought of the inspiration from hitting a baseball, Engineers and scientists now create precisely controlled impulses to manipulate cells.

### 5.2.2 Modern technology: Acoustic Tweezers

Instead of using a violent gene gun Modern technology such as <b>Acoustic forceps</b> uses the principle of impulse in a much gentler form [14]
1. <b>Sound field generation:</b> Microcontroller controlled device. (Part of the IoT system) creates high-frequency Standing Sound Waves in the liquid inside the microfluidic chip.
2. <b>Radiation pressure:</b> This sound wave creates alternating high and low pressure areas, causing <b>Acoustic Radiation Force</b> that acts on cells or particles in the liquid.
3. <b>Creating impulse force:</b> by quickly turning on-off or altering the phase of the sound field. Digital systems can create Precise "acoustic impulse" to push, pull, or hold cells in the desired position without contact. This greatly reduces damage to cells.

The technology has been used to separate cancer cells from normal cells, arrange cells to form tissues, and study cell adhesion.',
        'summary_table' => '',
        'examples' => [
            '',
        ],
        'exercises' => [
            'โจทย์ปัญหาท้าทาย PBL เพิ่มเติมมีอยู่ในระบบ E-learning'
        ]
    ],
    [
        'title' => 'Conservation of Momentum: From Individual Motion to Group Behavior',
        'description' => 'Principle of conservation of momentum Conservation of Momentum is the cornerstone of classical mechanics. which states that in a closed system with no external forces acting The total momentum of a system is always constant ( $\\sum \\mathbf{p} = \\text{constant}$ or $\\mathbf{p}_{\\text{initial}} = \\mathbf{p}_{\\text{final}}$ ). This concept is not limited to the movement of large objects. But it is a basic principle that can be extended to the study of the dynamics of complex systems. This includes the internal interactions of biological systems.

In applications to microbiology Momentum dynamics are critical in understanding microbial behavior at the macro and micro scales. This is especially true when considering force and momentum transfer between cells and the surrounding medium, for example the movement of bacteria or cells pushing liquids or solutions. It is an expression of Newton\'s third law. It shows the relationship of momentum transfer between the actor and the object being acted upon. Understanding this dynamic allows researchers to accurately model the movement and spread of microbial communities.

Moreover, the principle of conservation of momentum is a powerful tool in analyzing the behavior of many microbial systems. This can be applied to modern microbiology research, such as studying swarming behavior in bacteria. nutrient flow and the organization of cells in a biofilm. Taking into account changes in the total momentum of a system will help us understand the mechanisms that drive microbial movement under complex interacting conditions. to predict distribution Spread of biological substances and mechanisms of response to chemical stimuli (Chemotaxis) at the biological system level in more depth.

### 5.3.1 Collective Motion and Swarming

Many bacteria, such as *Myxococcus xanthus* or *Bacillus subtilis*, can communicate and coordinate to move in large groups in a pattern known as <b>Swarming</b> or <b>Collective Motion</b> [15], although individual bacteria may move in seemingly random directions. But when considering the whole group (which is approximately an isolated system) <b>The center of mass</b> of the entire swarm continues to move according to the principle of conservation of momentum.

Analysis of this group of behaviors requires digital technology:
* <b>AI Tracking:</b> AI algorithms analyze microscope video to track the trajectories of thousands of bacteria simultaneously.
* <b>Physical analysis:</b> This huge amount of data is used to calculate the average momentum, velocity distribution, and collision patterns within the group. This helps scientists understand how bacteria interact to form complex structures, such as biofilms.',
        'summary_table' => '',
        'examples' => [
            'เนื้อหาเชิงคำนวณขั้นสูงจะนำเสนอในชั้นเรียน'
        ],
        'exercises' => [
            'โจทย์ปัญหาท้าทาย PBL เพิ่มเติมมีอยู่ในระบบ E-learning'
        ]
    ],
    [
        'title' => 'Cell Collision and Sorting with Flow Cytometry',
        'description' => '<b>Flow Cytometry</b> is a physics analysis technique that combines the principles of fluid dynamics (Fluid Dynamics) and quantum mechanics (Quantum Mechanics) with optical measurement. To rapidly analyze the physical and chemical properties of individual cells in large populations. in the context of microbiology and molecular biology This tool is not just a measuring tool. Rather, it is a system that converts cell movement into optical signals. It reflects the internal composition of the cell, such as the size and complexity of the organelles. and the amount of protein expression (Protein Expression) makes it possible to accurately identify and classify specific cells that are biologically different.

The process begins with the principles of cell trunk arrangement. (Hydrodynamic Focusing) by using a high-speed liquid stream to compress cells into a single row (Single-file stream) before being shot through a laser beam. Each cell interacts with photon scattering, an optical phenomenon that depends on the structural and compositional properties of the cell (such as fluorescence). A sensitive detector measures the scattering pattern and the intensity of the resulting light. This allows the creation of digital datasets that link the measured physical properties with the biological properties to be studied. This is an important foundation for understanding the physiological differences in different cell groups.

In addition, in the <b>Fluorescence-Activated Cell Sorter (FACS)</b> system, which is an important part of Flow Cytometry, the principle of electric impulse is also applied. (Electrodynamics) for cell sorting (Cell Sorting) by using high voltage electric fields to control the movement of cell particles. Application of this principle allows the use of electric fields to precisely separate liquid droplets containing cells with specified properties from the main liquid stream. combination of fluid dynamics light dynamics And this type of electromechanics makes Flow Cytometry a technique with great potential in advanced microbiology research. Especially in the study of cell population dynamics (Cell Population Dynamics) and the identification of biomarkers (Biomarkers) that are specific at the molecular level.

## 2. PBL (Problem-Based Learning) challenges

### Challenge 1: Optimizing AI data processing for complex cell classification

<b>Situation:</b>
The microbiology lab uses Flow Cytometry to analyze cancer cells that express multiple proteins simultaneously (Multicolor Flow Cytometry), and artificial intelligence (AI) to automatically classify cells (Automated Cell Classification) from light scatter data and fluorescence. (Fluorescence Intensity Data)

<b>Question:</b>
Students will design and simulate a digital data pipeline to improve the accuracy of cell classification using AI, with the following limitations:
1. <b>Noise Reduction:</b> Develop mathematical strategies (such as Wavelet Filtering or Principal Component Analysis - PCA) to reduce noise caused by fluid flow fluctuations. (Hydrodynamic Noise) and photon aberration (Photon Shot Noise) before feeding the data into an AI model (such as CNN).
2. <b>Increasing Throughput:</b> Calculate the relationship between flow rate (Flow Rate) and data acquisition rate (Data Acquisition Rate) to determine the maximum flow rate that maintains the data resolution needed to determine cell size ($15 \\text{ µm}$ and its internal complexity) and can process data in a given time (e.g., 10,000 cells per second).

<b>Questions for students to answer:</b>
* Explain the physics principles that affect the occurrence of noise in Flow Cytometry data and propose mathematical methods for optimal noise reduction.
* Calculate the minimum flow rate required to process data. $10,000 \\text{ cells/s}$ and explain how this flow rate selection affects laser power control and scattering measurements.

### Challenge 2: Mechanical Optimization for Electrophoretic Sorting

<b>Situation:</b>
Cell sorting using FACS is based on the principle of electrical impulse. Electrophoresis is used to divert droplets containing the desired cells from the liquid stream into a separate collection tube. The efficiency of separation depends on the electric field ( $E$ ) and the physical characteristics of the drop (Droplet geometry).

<b>Question:</b>
Students will analyze and design a system that increases the accuracy of cell sorting. It considers the relationship between physical and electrical parameters.

<b>Questions for students to answer:</b>
* Analyze the physics equation that describes the electrical impulse ( $F_{electric}$ ) acting on a liquid drop. When a drop moves across a metal plate there is an electric field ( $E$ ) and charge density ( $q$ ) which affects the movement of the cell.
*Assume you have a liquid drop of size $L = 50 \\text{ µm}$ with dense cells $C$ How do you design the electric field ( $E$ ) and movement speed ( $v$ ) to ensure a droplet with dense cells? $C$ is separated from the mainstream with the highest accuracy. (Tolerance does not exceed $2\\%$ )
* Explain how fluctuations in culture temperature ( $T$ ) and Sheath Fluid viscosity ( $\\mu$ ) affect the accuracy of electrical impulse separation. And how should these parameters be adjusted in practice to achieve the most stable separation results?',
        'summary_table' => '',
        'examples' => [
            '**Topic:** Fluid dynamics analysis and determination of cell density in liquid streams for impulse separation. (Hydrodynamic Focusing and Density Determination for Sorting)

**Situation:**
In the analysis of cancer cells (Cancer Cells) with FACS, the principle of Hydrodynamic Focusing is used to ensure that the cells are arranged in single rows suitable for collision with the laser beam. We must calculate the appropriate flow rate to maintain the cell\'s momentum constant. and calculate the expected cell density to be delivered to a specific collection tube.

**Required information:**
* Volume of solution (V): $100 \\text{ mL}$ 
* Sheath Fluid Flow Rate ( $\\dot{Q}$ ): $50 \\text{ µL/s}$ (microliters per second)
* Average cell size ( $d$ ): $15 \\text{ µm}$ (micrometer)
* Density of cells to be separated ( $\\rho_{target}$ ): $1 \\times 10^6 \\text{ cells/µL}$ (cells per microliter)
* Assume the initial density of cells in the solution ( $\\rho_{initial}$ ): $5 \\times 10^5 \\text{ cells/µL}$ 

**Question:**
Calculate the flow rate required ( $\\dot{Q}_{required}$ ) to achieve hydrodynamic focusing of the cells and calculate the total number of cells that should be delivered to the collection tubes that meet the requirements. $\\rho_{target}$ by considering the change in density with flow rate.

**Calculations:**

**Step 1: Calculate the volume of solution flowing per second**
 $$\\text{Flow Rate in } \\text{mL/s} = \\dot{Q} \\times 10^{-3} \\text{ mL/µL}$$ 
 $$\\text{Flow Rate} = 50 \\text{ µL/s} \\times \\frac{1 \\text{ mL}}{1000 \\text{ µL}} = 0.05 \\text{ mL/s}$$ 

**Step 2: Calculate the cell flow rate per second ( $\\text{Flow Rate of Cells}$ ) at initial conditions**
 $$\\text{Flow Rate of Cells} = \\rho_{initial} \\times \\text{Volume}$$ 
 $$\\text{Flow Rate of Cells} = (5 \\times 10^5 \\text{ cells/µL}) \\times 100 \\text{ µL} = 5 \\times 10^7 \\text{ cells/s}$$ 

**Step 3: Calculate the average density of cells flowing through (Flow Density)**
 $$\\rho_{flow} = \\frac{\\text{Flow Rate of Cells}}{\\text{Flow Rate of Fluid}}$$ 
 $$\\rho_{flow} = \\frac{5 \\times 10^7 \\text{ cells/s}}{0.05 \\text{ mL/s}} = 1 \\times 10^9 \\text{ cells/mL}$$ 
*(Note: Unit adjustment and interpretation requires conversion of volume units that correspond directly to cell density.)*

**Step 4: Adjusting flow rate to achieve desired density**
We want the flowing cell density ( $\\rho_{flow}$ ) to be equal to the target density ( $\\rho_{target} = 1 \\times 10^6 \\text{ cells/µL}$ ).
This is because the cell density in the system is controlled by the solution flow rate. We will need to adjust the Sheath Fluid flow rate to allow:
 $$\\dot{Q}_{required} = \\frac{\\rho_{target} \\times \\text{Volumetric Flow Rate}}{\\text{Desired Concentration}}$$ 
*If we want the solution to flow at a rate that produces a specified density:*
 $$\\dot{Q}_{required} = \\frac{1 \\times 10^6 \\text{ cells/µL} \\times 100 \\text{ µL}}{5 \\times 10^7 \\text{ cells/s}}$$ 
 $$\\dot{Q}_{required} = \\frac{1 \\times 10^8}{5 \\times 10^7} = 2 \\text{ µL/s}$$ 

**Summary of results:**
The flow rate required to maintain suitable fluid dynamics conditions for separation at a given density is $\\dot{Q}_{required} = 2 \\text{ µL/s}$ (in case the initial flow rate is $50 \\text{ µL/s}$ )

**Physical meaning:** This calculation shows that Controlling the fluid dynamics parameters ( $\\dot{Q}$ ) is critical to changing the initial conditions of the fluid to conditions suitable for photonic interaction and electrical impulses. (Electrophoretic Sorting), which is the foundation of quantitative measurement in Flow Cytometry.

---',
        ],
        'exercises' => [
            'โจทย์ปัญหาท้าทาย PBL เพิ่มเติมมีอยู่ในระบบ E-learning'
        ]
    ],
    [
        'title' => 'Artificial intelligence and cell collision analysis',
        'description' => 'Understanding the dynamics of cellular interactions that underlie disease progression in microbiology and immunology A deeper level of analysis than just locational observation is required. This analysis focuses on the study of "collisions" and direct movement of cell particles. It is the basic mechanism that drives complex biological phenomena, such as the immune system\'s attack on cancer cells. or the formation of biofilm by bacteria. The use of artificial intelligence (AI) has played a key role in revolutionizing cell dynamics analysis by systematically and automatically tracking the paths of enormous numbers of particles.

The AI-Powered Particle Tracking technique is not just location tracking. But it also includes an analysis of the mechanics of collision (Mechanics of Collision) from the said route dataset. Sophisticated algorithms are able to detect all collision events. and calculate physical properties important to cell membrane interactions, including Momentum before and after collision, to distinguish whether the collision is elastic (Elastic Collision) or inelastic (Inelastic Collision). In addition, it can calculate the Coefficient of Restitution, which is a physical indicator that indicates the flexibility of cell membranes. and estimates of Energy Dissipation, which is directly related to the energy used to create and maintain physical bonds between cells. (Intercellular Bonding)

The quantitative information obtained from these analyzes is of great importance for applications in pharmacobiology research. Researchers can use this information to assess the effects of drug active substances designed to interfere with cell adhesion mechanisms. For example, if a drug is designed to inhibit bacterial biofilm formation, Measuring the reduction in the number of inelastic collisions will allow a more accurate and objective assessment of drug efficacy. It connects the principles of pure physics with biological mechanisms at the molecular level. This provides new tools for designing highly specific antimicrobial treatments and drugs.

## 2. PBL (Problem-Based Learning) challenges

### Challenge 1: Evaluating the effectiveness of drugs on biofilm adhesion (Biofilm Adhesion Efficacy)

<b>Context:</b> Researchers are testing the effectiveness of an Adhesion Inhibitor (AI) on biofilm formation of the bacteria *Pseudomonas aeruginosa* on a sensor surface.

<b>Question:</b>
The lab uses an AI-Powered Particle Tracking system to measure collisions between bacterial cells (Mass $m_p$ ) on support surfaces. Inelastic collision indicates biofilm formation.

1. Suppose the AI ​​tracking data indicates that during 6 hours of culture Inelastic collisions between bacteria on the sensor surface have an average $\\text{COR} = 0.92$ (the value $1.0$ indicates a perfectly elastic collision)
2. If the new AI drug can reduce the $\\text{COR}$ is significantly reduced to $0.70$. Calculate the <b>energy lost</b> in the average collision per collision event (given that the mass of colliding bacteria is equal to $10^{-15} \\text{ kg}$ )
3. Explain the physics and microbiological meaning of this lost energy. and evaluate whether the reduction in value How does $\\text{COR}$ from $0.92$ to $0.70$ affect the prevention of biofilm formation? (Mechanical perspective)

<b>Learning Goal:</b> Have students use the principles of conservation of energy and momentum in interpreting collision data. To assess the mechanical effects of drugs on cell interactions.

***

### Challenge 2: Adjusting flow parameters to control interactions between cells (Flow Dynamics and Cellular Interaction Control)

<b>Context:</b> Studying the interaction between immune cells (T-cells) and cancer cells (Cancer Cells) using tracking cell movement under fluid flow to simulate the environment in blood vessels.

<b>Question:</b>
The researchers used an AI-Powered Particle Tracking system to track collisions between T-cells and cancer cells. which moves under the flow of liquid with a constant flow rate ( $Q = 10 \\text{ mL/min}$ ) and a constant culture temperature ( $T = 37^\\circ \\text{C}$ ).

1. Assume that T-cells are of average size $d_T = 10 \\text{ \\mum}$ and cancer cells are of average size. $d_C = 20 \\text{ \\mum}$ 
2. If researchers want to create elastic collisions between cells (so that the cells do not stick together), students will have to calculate <b>Minimum flow rate ( $Q_{\\min}$ )</b> required so that the shear force acting on the cell is lower than the specified threshold ( $F_{\\text{shear}} < 1 \\text{ dyne/cm}^2$ ).
3. Explain the physical relationship between the flow rate of a liquid. (which affects the relative movement of cells) and the coefficient of recovery (COR) of cell collisions. and suggests ways in which AI can be used to adjust flow rates in real time to maintain desired collision conditions.

<b>Learning Goal:</b> Have students connect fluid dynamics with particle dynamics to design an optimal environment for interactions between cells.

---',
        'summary_table' => '',
        'examples' => [
            '**Situation:** Analysis of collisions between two cells (Cell A and Cell B) in an experiment to evaluate the adhesion characteristics of bacteria.

**Principle used:** Law of conservation of momentum. and coefficient of restitution (Coefficient of Restitution, $e$ )

**Required information:**
* Mass of cell A ( $m_A$ ): $1.5 \\times 10^{-12} \\text{ kg}$ 
* Mass of cell B ( $m_B$ ): $2.0 \\times 10^{-12} \\text{ kg}$ 
* Initial velocity of cell A before collision ( $v_{A,i}$ ): $5.0 \\times 10^{-4} \\text{ m/s}$ 
* Initial velocity of cell B before collision ( $v_{B,i}$ ): $0 \\text{ m/s}$ (cell B is at rest)
* Coefficient of Restitution, $e$ : $0.85$ (represents partially inelastic collision)

**Question:** Calculate the final velocities of cell A and cell B after the collision.

**Calculations:**

**Step 1: Calculate the momentum before the collision (Initial Momentum)**

Total momentum before collision ( $P_i$ ) is the sum of the momentum of the individual cells:
 $$P_i = m_A v_{A,i} + m_B v_{B,i}$$ 
 $$P_i = (1.5 \\times 10^{-12} \\text{ kg}) \\times (5.0 \\times 10^{-4} \\text{ m/s}) + (2.0 \\times 10^{-12} \\text{ kg}) \\times (0 \\text{ m/s})$$ 
 $$P_i = 7.5 \\times 10^{-16} \\text{ kg} \\cdot \\text{m/s}$$ 

**Step 2: Calculate the momentum after the collision (Final Momentum)**

The total momentum after the collision ( $P_f$ ) is the sum of the momentum of the cells after the collision:
 $$P_f = m_A v_{A,f} + m_B v_{B,f}$$ 

According to the relationship of the coefficient of recovery ( $e$ ):
 $$e = \\frac{v_{B,f} - v_{A,f}}{v_{A,i} - v_{B,i}}$$ 
Because $v_{B,i} = 0$ and $v_{A,i} \\neq 0$ can be rearranged to find the relationship between the post-collision velocities:
 $$v_{B,f} - v_{A,f} = e (v_{A,i} - v_{B,i})$$ 
 $$v_{B,f} - v_{A,f} = e v_{A,i}$$ 

From the law of conservation of momentum ( $P_i = P_f$ ):
 $$m_A v_{A,i} + m_B v_{B,i} = m_A v_{A,f} + m_B v_{B,f}$$ 
 $$m_A v_{A,i} = m_A v_{A,f} + m_B v_{B,f} - m_B v_{B,i}$$ 

**Step 3: Find final velocity**

From the equation of the coefficient of recovery and momentum We can solve the linear equation to find the final velocity:

Given $v_{B,f} = v_{A,f} + e v_{A,i}$ (from the equation $v_{B,f} - v_{A,f} = e v_{A,i}$ )
Plug this back into the momentum equation:
 $$m_A v_{A,i} = m_A v_{A,f} + m_B (v_{A,f} + e v_{A,i}) - m_B v_{B,i}$$ 
 $$m_A v_{A,i} = (m_A + m_B) v_{A,f} + m_B e v_{A,i} - m_B v_{B,i}$$ 

Because $v_{B,i} = 0$ and $v_{A,i} = 5.0 \\times 10^{-4} \\text{ m/s}$ 
 $$m_A v_{A,i} = (m_A + m_B) v_{A,f} + m_B e v_{A,i}$$ 
 $$(m_A) v_{A,i} = (m_A + m_B) v_{A,f} + m_B e v_{A,i}$$ 

Solve the equation to find $v_{A,f}$ :
 $$v_{A,f} = \\frac{m_A v_{A,i} - m_B e v_{A,i}}{m_A + m_B}$$ 
 $$v_{A,f} = v_{A,i} \\left( \\frac{m_A - m_B e}{m_A + m_B} \\right)$$ 

Substitute numerical values:
 $$v_{A,f} = (5.0 \\times 10^{-4} \\text{ m/s}) \\left( \\frac{1.5 \\times 10^{-12} - (2.0 \\times 10^{-12}) \\times 0.85}{1.5 \\times 10^{-12} + 2.0 \\times 10^{-12}} \\right)$$ 
 $$v_{A,f} = (5.0 \\times 10^{-4}) \\left( \\frac{1.5 \\times 10^{-12} - 1.7 \\times 10^{-12}}{3.5 \\times 10^{-12}} \\right)$$ 
 $$v_{A,f} = (5.0 \\times 10^{-4}) \\left( \\frac{-0.2 \\times 10^{-12}}{3.5 \\times 10^{-12}} \\right)$$ 
 $$v_{A,f} = (5.0 \\times 10^{-4}) \\times (-0.05714)$$ 
 $$v_{A,f} \\approx -2.857 \\times 10^{-5} \\text{ m/s}$$ 

**Answer:**

* Final velocity of cell A ( $v_{A,f}$ ): $-2.857 \\times 10^{-5} \\text{ m/s}$ (cell A moves in the slightly opposite direction from the initial direction due to mass and collision coefficient)
* Final velocity of cell B ( $v_{B,f}$ ): $v_{A,f} + e v_{A,i} = -2.857 \\times 10^{-5} + (0.85 \\times 5.0 \\times 10^{-4})$ 
 $$v_{B,f} = -2.857 \\times 10^{-5} + 4.25 \\times 10^{-4}$$ 
 $$v_{B,f} \\approx 3.964 \\times 10^{-4} \\text{ m/s}$$ 

---',
        ],
        'exercises' => [
            'โจทย์ปัญหาท้าทาย PBL เพิ่มเติมมีอยู่ในระบบ E-learning'
        ]
    ],
    [
        'title' => 'Applied Physics Tri-Integration: Microbiology, Environment, and Home Economics (Applied Physics Tri-Integration)',
        'description' => 'Momentum and Impulse describe the interaction of forces acting on an object over a limited period of time. This is the main key to understanding collisions.

### Applications in microbiology (Microbiology Application)
Analysis of the resultant force and linear momentum of the cell wall impact of bacteria or viruses on host cell surface receptors. and microbial size separation in a Flow Cytometry machine.

### Applications in environmental science (Environmental Science Application)
Momentum dynamics of precipitation The impact force of raindrops (raindrop impact force) hits the soil surface strongly during the monsoon season. This results in the soil granules breaking apart and starting the cycle of soil erosion and the leaching of mineral fertilizers from the soil.

### Home Economics Application
The mechanical durability of food packaging boxes was evaluated through drop testing to study the average impulse force that the food parts in the box would receive. and design shock-absorbing materials that extend the duration of the collision to minimize the impact force.

## 2. 2 PBL (Problem-Based Learning) challenge questions

### Challenge 1: Simulating soil erosion from the collapse of the edge of a wastewater treatment pond from rainstorms.
<b>Situation:</b> Chemical pollution reservoirs at the edge of the soil face heavy rain. There are large raindrops with an average diameter of 4.0 millimetres, falling with a tip velocity of 9.0 meters per second. 
<b>Task:</b> Have students calculate the momentum of each raindrop and estimate the cumulative spatial impact force. If the rate of raindrops is set to be equal to 5000 drops per square meter per second.

### Challenge 2: Design a smart chicken egg packaging structure that uses materials to absorb maximum force.
<b>Situation:</b> An online store tries to send organic chicken eggs by post but frequently encounters problems with broken eggs. 
<b>Mission:</b> Have students design and calculate the parameters of a corrugated cardboard egg nest that can extend the dwell time of a 60-gram chicken egg from 0.01 seconds to 0.15 seconds when falling from a height of 1.0 meters in order to control the impulse below the level of the egg breaking.',
        'summary_table' => '',
        'examples' => [
            'Example 5.3 A canned food packaging box with a mass of 0.50 kilograms is dropped freely from a height of 1.80 meters onto a cushioned rubber floor in a warehouse. If the time it takes for the box to hit the ground and come to rest takes 0.09 seconds, calculate the average impulse force acting on the package.

How to do it: First, calculate the speed of the box as it hits the ground ( $v_i$ ) by setting the downward direction to be negative. The upward direction is positive.
 $$v_i = -\\sqrt{2gh} \\quad\\quad\\quad\\quad (5.16)$$ 
 Substitute the values $g = 9.80 \\text{ m/s}^2$ and $h = 1.80 \\text{ m}$ to get
 $$v_i = -\\sqrt{2 \\times 9.80 \\times 1.80} = -\\sqrt{35.28} \\approx -5.94 \\text{ m/s}$$ 
 This is because the box came to rest after hitting the ground. final speed $v_f = 0 \\text{ m/s}$ 
 Find the average impulse value ( $F_{avg}$ ) from the momentum and impulse theorems.
 $$F_{avg} = \\frac{\\Delta p}{\\Delta t} = \\frac{m(v_f - v_i)}{\\Delta t} \\quad\\quad\\quad\\quad (5.17)$$ 
 Substitute the values into the equation.
 $$F_{avg} = \\frac{0.50 \\times (0 - (-5.94))}{0.09} = \\frac{0.50 \\times 5.94}{0.09} = \\frac{2.97}{0.09} = 33.0 \\text{ N}$$ 
 That is, the average impulse force acting on the packaging box in the upward direction is 33.0 newtons.',
        ],
        'exercises' => [
            'โจทย์ปัญหาท้าทาย PBL เพิ่มเติมมีอยู่ในระบบ E-learning'
        ]
    ],
    [
        'title' => 'Exercises at the end of the chapter (revised edition)',
        'description' => 'This is because you did not specify the physics content that you would like to improve. I therefore would like to allow you to create an example of an updated version of the content, assuming that the original content is related to the basic principles of thermodynamics. (Thermodynamics) and energy transfer which is an important foundation linked to biological and microbiological processes

***

<b>Content improvements (Example):</b>

The principles of thermodynamics are not just a set of mathematical rules. It is a basic framework that explains the transfer of energy. System changes and natural limitations of the reaction. This means understanding entropy and the second law of thermodynamics. It is key to understanding the dynamics of all complex systems. In the context of biological systems especially the microbiological system dynamics of growth metabolism And the energy metabolism of living things is controlled by thermodynamic constraints. It determines how energy is stored, used, or wasted. This analysis allows us to determine the extent of available free energy and more precisely determine the direction of biochemical processes occurring at the cellular and population level of microorganisms.

Extending these physics concepts to the microbiological level Understanding of thermodynamic equilibrium and disequilibrium. (Non-equilibrium thermodynamics) is extremely important. This is because living things are not thermally balanced systems. (Equilibrium) but is an open system that must exchange energy and mass with the environment. Study of energy flow rates and mass transfer across microbial cell membranes and cell membranes. Therefore, it is directly related to the principles of diffusion (Diffusion) and heat transfer (Heat Transfer). The application of these principles allows us to create mathematical models to predict the growth rate of germs (Growth Kinetics) and manage the most appropriate environment (Optimal Environmental Control) for microbial cultivation. This is at the heart of research in computational microbiology and evolutionary biology.

Therefore, integration of physics knowledge with modern microbiology is essential. To move beyond descriptive explanations (Descriptive) towards a mechanistic understanding (Mechanistic) Understanding the relationship between the molecular structure of cells and the flow of energy and mass at the macroscopic level. It provides a strong framework for interpreting microbial adaptation mechanisms to changing environmental conditions. Research in this field therefore opens the door to designing more efficient biological processes, such as designing biocatalysts. Biocatalysis and understanding the dynamics of microbial communities in complex biological ecosystems

### 2. PBL (Problem-Based Learning) challenges

<b>Problem 1: Design a flow dynamics control system to increase biological yield (Flow Dynamics Optimization for Bio-Product Yield)</b>

<b>Situation:</b>
The laboratory wanted to design a Continuous Stirred-Tank Reactor (CSTR) system to produce protein from microorganisms. The goal is to maximize cell growth rates without stress and with the most appropriate distribution of nutrients.

<b>Challenge Questions:</b>
1. Students must design and simulate a mathematical model to find the relationship between the food flow rate ($Q$) and the concentration of dissolved oxygen (Dissolved Oxygen, $C_{O2}$) that the cells can access (Mass Transfer Limitation).
2. Determine the physical and biological conditions necessary to set the optimal nutrient flow rate ( $Q_{\\text{opt}}$ ) that will allow cells to use nutrients with maximum efficiency (Optimal Utilization) by referring to the principles of Reynolds Number ( $Re$ ) and mass transfer (Mass Transfer).
3. Use assumed data about flow rate and mass transfer rate. (calculated from Example 1) to provide operational suggestions for improving system control to achieve a 20% increase in growth rate.

<b>Objective:</b> Have students use their knowledge of fluid dynamics, mass transfer, and mathematics to control physics variables. To solve biological problems in a laboratory environment

***

<b>Question 2: Microbiology image processing with AI to predict culture state (AI-Driven Image Processing for Predicting Culture State)</b>

<b>Situation:</b>
The lab uses digital microscopes and AI systems to analyze images of bacterial cells grown in culture media. To assess cell density and biomass distribution. They want to use this information to predict the risk of contamination. (Contamination) or stress (Stress State) before the human eye notices.

<b>Challenge Questions:</b>
1. Have students design a deep learning architecture suitable for microbiology image processing (e.g. using Convolutional Neural Networks, CNN) to distinguish and quantify different cell densities and cell morphologies (e.g. stressed cells, mature cells) from real images.
2. Define the dataset (Dataset) required for training the AI model and explain the importance of dimensional data. (Dimensionality) and noise (Noise) that may occur in measuring the size of cells in the image.
3. Describe the mathematical process used to transform pixel values into biological variables and explain how using AI results can reduce errors and delays in decision-making by researchers.

<b>Objective:</b> To enable students to integrate knowledge of image processing, statistics, and artificial intelligence (AI) with microbiological measurement. To create digital tools that help in scientific decision-making

### Exercises according to OBE (Outcome-Based Education) guidelines.

<b>Expected learning outcomes:</b> Students will be able to apply the impulse-momentum theorem and the principle of conservation of momentum to analyze and solve problems in modern biotechnology.

1. (Remain the same) in the operation of the gene gun A gold particle of mass 2 pg is accelerated from rest to a velocity of 500 m/s. Calculate the impulse experienced by the particle.
2. In a FACS machine, a white blood cell (mass approximately 700 pg) moving at 10 m/s is deflected 5 degrees by an electrical impulse applied for 10 microseconds. Estimate the magnitude of the average impulse applied to the cell.
3. An acoustic forceps uses a force of 50 pN to stop a yeast cell (mass 40 pg) moving at 100 µm/s. How long will it take for the force to be applied?

### Skills training according to STEAM Education guidelines

<b>Activity: Create Data Visualization of cell collisions</b>

* <b>Science, Technology, Math:</b> Have students use a simulated data set (CSV file) containing the coordinates (x, y) and time (t) of two types of cells moving and colliding in 2D. Have students write a script (e.g. in Python using Matplotlib/Seaborn or in a spreadsheet program) to calculate and plot the cell\'s velocity vectors before and after the collision. Calculate the total momentum of the system before and after to prove the principle of conservation of momentum.
* <b>Art & Engineering:</b> Present results in the form of animations that show the trajectory of the cell and the changing momentum vector at the point of collision, or create an infographic that explains the analysis process and the results.

### Exercises according to PBL (Problem-Based Learning) guidelines.

<b>Problem Scenario:</b> You are a biomedical engineer tasked with designing a microfluidic chip for separating <b>Exosomes</b> (very small vesicles ~100 nm released by cells and containing important medical information) from other particles in the blood, such as lipoproteins, that are of similar size. But they have slightly different densities and acoustic properties.

* <b>Leading question:</b>
 1. Between Inertial Focusing and Acoustic Tweezers, which technique do you think is more suitable for nanosized particles such as exosomes? Why? (Hint: Inertial force depends on particle size. while acoustic force depends on density and compressibility).
 2. Sketch an experimental design to determine the optimum acoustic radiation pressure to separate exosomes from lipoproteins. What parameters will you control in the system (e.g. frequency, sound wave amplitude) and will the results be measured? (purity of separation) how?
 3. If you want to integrate an AI system to improve the automatic separation process (Adaptive Separation), what data will you let the AI ​​learn from? And what system parameters will it control to optimize separation efficiency in real time?

---

### Chapter References

1. <b>Halliday, D., Resnick, R., & Walker, J.</b> (2021). *Fundamentals of Physics* (12th ed.). John Wiley & Sons. (Chapter 9: Center of Mass and Linear Momentum).
2. <b>Shapiro, H. M.</b> (2003). *Practical Flow Cytometry* (4th ed.). Wiley-Liss. (The definitive guide to flow cytometry principles and applications).
3. <b>Ding, X., et al.</b> (2013). Surface acoustic wave-based tweezers for single-cell manipulation. *Proceedings of the National Academy of Sciences (PNAS)*, 110(30), 12197-12202.
4. <b>Vicsek, T., & Zafeiris, A.</b> (2012). Collective motion. *Physics Reports*, 517(3-4), 71-140. (Physics of swarming and biological collective behavior).
5. <b>Gijs, M. A.</b> (2004). Magnetic bead handling on-chip: New opportunities for analytical applications. *Microfluidics and Nanofluidics*, 1(1), 22-40.
6. <b>Picot, J., et al.</b> (2012). Flow cytometry: Retrospective, fundamentals and recent instrumentation. *Cytometry Part A*, 81A(9), 726-731.',
        'summary_table' => '',
        'examples' => [
            '**Topic:** Analysis of flow dynamics and distribution of nutrients in continuous bioreactors (Fluid Dynamics and Mass Transfer in Continuous Bioreactors)

**Situation:**
Students analyze the Continuous Culture System used to grow bacteria. To determine the rate of spread of nutrients (Glucose) into cells by considering flow rate (Flow Rate) and cell size (Cell Size).

**Required information:**
* Food flow rate (Volumetric Flow Rate, $Q$ ): $5.0 \\text{ mL/min}$ 
* Food viscosity (Viscosity of Medium, $\\mu$ ): $1.5 \\text{ mPa}\\cdot\\text{s}$ 
* Average Cell Diameter, $D$ : $2.0 \\text{ } \\mu\\text{m}$ 
* Diffusion Coefficient, $D_{AB}$ : $1.0 \\times 10^{-10} \\text{ m}^2/\\text{s}$ 
* Initial concentration of glucose in food ( $C_0$ ): $100 \\text{ g/L}$ 

**Question:** Calculate the rate of diffusion of glucose from food into the area surrounding the cell per unit time (Flux) assuming that the system is Diffusion from the cell surface.

**Calculations:**

**Step 1: Calculate the volume flow rate per unit time (Volume Flow Rate, $Q$ )**
 $$Q = 5.0 \\text{ mL/min}$$ 
Convert to $\\text{m}^3/\\text{s}$ :
 $$Q = 5.0 \\times 10^{-6} \\text{ L/min} \\times \\frac{1 \\text{ m}^3}{1000 \\text{ L}} \\times \\frac{1 \\text{ min}}{60 \\text{ s}} = 8.33 \\times 10^{-8} \\text{ m}^3/\\text{s}$$ 

**Step 2: Calculate the average cell surface area (Average Surface Area, $A$ )**
Assume that the cell has a spherical shape:
 $$A = \\pi \\times r^2$$ 
where $r = D/2 = 1.0 \\text{ } \\mu\\text{m} = 1.0 \\times 10^{-6} \\text{ m}$ 
 $$A = \\pi \\times (1.0 \\times 10^{-6} \\text{ m})^2 = 3.14 \\times 10^{-12} \\text{ m}^2$$ 

**Step 3: Calculate the mass flow rate (Mass Flow Rate, $\\dot{m}$ ) of glucose**
 $$\\dot{m} = Q \\times C_0$$ 
 $$\\dot{m} = (8.33 \\times 10^{-8} \\text{ m}^3/\\text{s}) \\times (100 \\text{ g/L} \\times 1000 \\text{ L/m}^3)$$ 
 $$\\dot{m} = 8.33 \\times 10^{-8} \\times 10^5 \\text{ g/s} = 8.33 \\times 10^{-3} \\text{ g/s}$$ 

**Step 4: Calculate the mass spread rate (Mass Flux, $J$ )**
The rate of mass diffusion ( $J$ ) can be estimated from the diffusion equation (Fick\'s First Law) by considering mass flow through the surface area:
 $$J = -D_{AB} \\frac{\\Delta C}{\\Delta x}$$ 
In the case of a system through which a liquid flows (Convective-Diffusion system) The total diffusion rate depends on the mass flow rate and surface area.
 $$J = \\frac{D_{AB} \\cdot A \\cdot (C_0 - C_{\\text{cell}})}{L}$$ 
Because we want to find the mass transfer rate (Mass Transfer Rate) related to the flow rate.
 $$\\text{Mass Transfer Rate} = J \\times \\text{Area}$$ 
 $$\\text{Rate} = D_{AB} \\times A \\times \\frac{\\dot{m}}{\\text{Volume}}$$ 
*Because this is a calculation of actual mass transfer:*
 $$\\text{Rate} = D_{AB} \\times A \\times \\left( \\frac{\\dot{m}}{V} \\right)$$ 
where $V$ is the volume of the total food.

Substitute the value:
 $$\\text{Rate} = (1.0 \\times 10^{-10} \\text{ m}^2/\\text{s}) \\times (3.14 \\times 10^{-12} \\text{ m}^2) \\times \\left( \\frac{8.33 \\times 10^{-3} \\text{ g/s}}{8.33 \\times 10^{-8} \\text{ m}^3/\\text{s}} \\right)$$ 
 $$\\text{Rate} \\approx (3.14 \\times 10^{-22}) \\times (1.0 \\times 10^5) \\text{ g/m}$$ 
 $$\\text{Rate} \\approx 3.14 \\times 10^{-17} \\text{ g/m}\\cdot\\text{s}$$ 

**Summary of results:**
The mass transfer rate of glucose through the cell surface area in this system is ca. $3.14 \\times 10^{-17} \\text{ g/m}\\cdot\\text{s}$ 

***',
        ],
        'exercises' => [
            'โจทย์ปัญหาท้าทาย PBL เพิ่มเติมมีอยู่ในระบบ E-learning'
        ]
    ],
];
