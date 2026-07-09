<?php

// Auto-generated from Markdown
$chapter_07_topics = [
    [
        'chapter_title' => 'Work, Energy, and the Economy of the Cell',
        'title' => 'Introduction: Currency of life in the digital age',
        'description' => 'Cells, as complex biological systems, are not just biochemical structures. It is a physics machine that operates under the laws of thermodynamics. (Thermodynamics) Molecular level activities such as the synthesis of substances. organelle transport and signal transmission It\'s all a continuous exchange of energy. Driven by Work\'s law and Gibbs\' free energy ($\\Delta G$), the core of applied biophysics is understanding how cells can acquire, store, and expend energy most efficiently. Through the mechanism of ATP molecules and low energy interactions. We will go beyond the basic physical description. To delve into the cellular economics that is controlled and determined by physics equations. which is an important foundation of biological thermodynamics. (Bioenergetics)

To explore this quantitative relationship We will use the tools of physics and advanced digital technology to bridge the gap between theory and biology, for example using <b>Isothermal Titration Calorimetry (ITC)</b> to precisely measure the thermal energy involved in the binding of molecules. It reveals the mechanism of action of important enzymes and proteins in microbiology. In addition, advanced techniques like <b>Optical Tweezers</b> allow us to manipulate and measure piconewton forces at the single molecule level. This reveals the dynamics of biological machinery and molecular motion like never before. Integrating these experimental data with the Smart Lab IoT system will enable faster and more dimensional bioenergetic analysis.

Moreover, Artificial intelligence (AI) has played a key role in revolutionizing bioenergy analysis. especially in divination <b>Binding Energy</b> between the drug and the protein target This is key to designing effective antibiotics and antiviral drugs. Understanding this energy dynamic is no longer just a theoretical definition. Instead, it is creating a new operating framework that uses physics, mathematics, and AI to design and improve biological mechanisms. So that we can truly control and design the energy pathways at the molecular level of living things.

## 2. 2 PBL (Problem-Based Learning) challenge questions

These problems are designed to enable students to use their mathematical analysis skills. (physics/mathematics) and digital data processing (AI/IoT) in the context of a microbiology laboratory.

### Problem 1: Design and analysis of the operation of Optical Tweezers in biological force measurement.

<b>Context:</b>
You are a researcher who uses Optical Tweezers to measure forces acting on biological molecules. Using Optical Tweezers requires an understanding of the physics of light and fluid mechanics.

<b>Question:</b>
Your team wants to measure the force acting on a target protein ( $\\text{Protein X}$ ) immobilized by a magnetic nanoparticle in a culture solution at temperature. $37^\\circ \\text{C}$ You will design and analyze data to determine the forces acting on proteins.

<b>Mission:</b>
1. <b>Physical Modeling:</b> Explains how Optical Tweezers use the principles of the physics of light to create and measure force (Work) at the molecular level. It connects the concept of piconewton force ( $\\text{pN}$ ) with the energy involved.
2. <b>Data Analysis:</b> Assume that the force measurement is $F = 150 \\text{ pN}$ Calculate the "work" (Work, $W$ ) done on this protein molecule. If a protein moves along a long path $L = 100 \\text{ nm}$ in the direction perpendicular to the force ( $90^\\circ$ ) Use a physics formula to show the relationship between force, work, and the associated change in potential energy.

<b>What students must present:</b>
* Setting up the physics equation used to measure force from Optical Tweezers.
* Calculation of Work values and analysis of the relationship between mechanical force and bioenergy.

---

### Challenge 2: Using AI and IoT to predict the binding energy of antibiotics (Binding Energy)

<b>Context:</b>
Smart Lab IoT uses Isothermal Titration Calorimetry (ITC) to measure the heat energy from molecular binding. which is important information in drug development

<b>Question:</b>
Your team is developing an artificial intelligence (AI) program to predict the binding energy ( $\\Delta G_{\\text{binding}}$ ) between a new antibiotic and a target protein to speed up the discovery process.

<b>Mission:</b>
1. <b>Data link:</b> Explain that the thermal energy data ( $\\Delta H$ and $\\Delta S$ ) obtained from the ITC machine (which is the result of measuring What role does $\\Delta G$ ) play in prediction? $\\Delta G_{\\text{binding}}$ using thermodynamic principles
2. <b>AI Model Design:</b> If you have multiple sets of drug binding data (Input dataset: $\\Delta H, \\Delta S$ ) Design the infrastructure of an AI model (e.g. Neural Network) that can receive this data and predict values. $\\Delta G_{\\text{binding}}$ most accurately
3. <b>IoT Processing:</b> Explain how IoT systems in the laboratory can be used to transmit data. $\\Delta H$ and $\\Delta S$ from the ITC machine to the AI ​​model and analyze the results in the form of How can a "Probability Score" be used to suggest improvements to antibiotic molecules?

<b>What students must present:</b>
* Explaining the thermodynamic principles used to relate thermal data to Gibbs free energy.
* Conceptual design of an AI/IoT system that integrates biophysical data with digital data processing.',
        'summary_table' => '',
        'examples' => [
            '**Topic:** Calculation of the Gibbs free energy ( $\\Delta G$ ) and the energy involved in the hydrolysis process of ATP in a biophysical context.

**Situation:**
Researchers are studying the hydrolysis reaction of ATP (Adenosine Triphosphate), the cell\'s main energy source. By measuring the Gibbs free energy ( $\\Delta G$ ) involved in the release of energy in breaking phosphate bonds. To understand the biochemical efficiency of this process.

**Required information:**
1. **Standard Gibbs free energy ( $\\Delta G^\\circ$ ) of the hydrolysis reaction of ATP:** $-30.5 \\text{ kJ/mol}$ (this value represents the energy release)
2. **Initial concentration of ATP in solution:** $10 \\text{ mM}$ (mM)
3. **Molecular mass of ATP ( $\\text{MW}_{\\text{ATP}}$ ):** $507.1 \\text{ g/mol}$ 

**Question:**
Calculate the Gibbs free energy ( $\\Delta G$ ) that the system will gain in hydrolysis of $1 \\text{ mole}$ of ATP, and calculate the amount of heat energy ( $\\text{Q}$ ) that is released when this reaction occurs at constant temperature.

**How to do it (Detailed Solution):**

**Step 1: Calculate the Gibbs free energy ( $\\Delta G$ )**
In thermodynamics we use the equation $\\Delta G = \\Delta H - T\\Delta S$. However, for biophysical applications involving changes in the state of a substance We can use the relationship between $\\Delta G$ and the concentration obtained:
 $$\\Delta G = \\Delta G^\\circ + RT \\ln Q$$ 
where:
* $\\Delta G^\\circ$ is the standard Gibbs free energy.
* $R$ is the Gibbs constant ( $8.314 \\text{ J/mol}\\cdot\\text{K}$ )
* $T$ is the temperature in Kelvin.
* $Q$ is the quotient of the current concentration to the initial concentration.

This is because we are interested in the change in energy of a system under given conditions. We will calculate the energy released by the reaction using $\\Delta G^\\circ$ is the base:
 $$\\Delta G_{\\text{reaction}} = -30.5 \\text{ kJ/mol}$$ 

**Step 2: Calculate the heat energy released ( $\\text{Q}$ )**
The released thermal energy ( $\\text{Q}$ ) is related to the Gibbs free energy ( $\\Delta G$ ) through the relationship:
 $$\\text{Q} = -\\Delta G$$ 

**Calculations:**
1. **Energy released ( $\\Delta G$ ):**
 $$\\Delta G = -30.5 \\text{ kJ/mol}$$ 
 (meaning the system will release net energy $30.5 \\text{ kJ}$ per mole of ATP)

2. **Calculation of heat energy ( $\\text{Q}$ ):**
 $$\\text{Q} = -(-30.5 \\text{ kJ/mol})$$ 
 $$\\text{Q} = 30.5 \\text{ kJ}$$ 

**Summary of results:**
Hydrolysis of $1 \\text{ mole}$ amount of ATP releases energy as heat energy equal to $30.5 \\text{ kJ}$, which demonstrates the energy efficiency used by cells to drive biological activity.

---',
        ],
        'exercises' => [
            'โจทย์ปัญหาท้าทาย PBL เพิ่มเติมมีอยู่ในระบบ E-learning'
        ]
    ],
    [
        'title' => 'Work and Energy: Physical Definitions',
        'description' => 'These basic principles of mechanics and thermodynamics are not merely a physics framework. But it also provides an important foundation for understanding microscopic energy transfer and storage processes in biological systems. which is the heart of modern microbiology research.

<b>Work (Work, W)</b> represents the mechanical energy transfer that occurs when a force acts on an object and causes the object to be displaced. It is calculated from the scalar product between force and distance ( $W = F \\cdot d$ ), which in the context of biological systems This energy is considered to be the rate of energy transfer through mechanical interactions or changes in the structure of a molecule, while <b>Kinetic Energy (KE)</b> ( $KE = \\frac{1}{2}mv^2$ ) describes the energy involved in the movement of matter or molecules. which in microbiology We can use this as a concept for analyzing protein movement, diffusion, or the flow of matter within cells.

The deepest connection is <b>Work-Energy Theorem</b> ( $W_{net} = \\Delta KE$ ) which emphasizes that the net work done on a system is equal to the change in the system\'s kinetic energy. This understanding extends to the concept of <b>Potential Energy (PE)</b> which is the energy stored in the system due to its position or structure. while in mechanics We are familiar with gravitational and elastic potential energy. But in the context of biology Potential energy has a much broader meaning. especially <b>Chemical Potential Energy</b> which is energy stored in the chemical bonds of molecules and the structure of biological substances. This chemical potential energy determines the driving force in all biological reactions. Synthesis, breakdown, and energy transfer in living systems. This is the basic principle that microbiologists use to analyze the balance of the metabolic system. and study changes in the state of compounds in the biological environment. This reflects that macrophysical phenomena are directly related to microscopic molecular dynamics.

## 2. 2 PBL (Problem-Based Learning) challenge questions

These questions are designed to help students integrate their knowledge of physics. biological measurement and data processing with AI

### Challenge 1: Finding the relationship between the flow of substances and changes in cellular kinetic energy (Flow Dynamics and Cellular KE)

<b>Context:</b> The research team is studying the effect of perfusion rate on the internal dynamics of dividing cells in a Biofilm system.

<b>Question:</b>
Students must design and simulate situations. Assuming that the food flow rate ( $Q$ ) has a direct effect on the inertial force and kinetic energy of the cell ( $KE$ ) moving inside the Bioreactor (considering the cell as a particle with constant mass $m$ )

1. <b>Modeling (Modeling):</b> Define a physical equation that shows the relationship between the kinetic energy received ( $\\Delta KE$ ) and the rate of flow of substance ( $Q$ ) through the system.
2. <b>Application (Application):</b> If it is found that increasing the flow rate from $1 \\text{ L/min}$ is $2 \\text{ L/min}$ resulting in the cell having more kinetic energy. $50 \\text{ J}$ Calculate the average force ( $F$ ) required to drive such a flow (assuming $d$ is the distance the molecules are moved).
3. <b>AI Data Analysis:</b> If the AI Vision system detects abnormalities in a cell\'s Kinetic Energy (indicating physiological stress), it uses this kinetic energy model to determine if the change Is the observed $KE$ consistent with the physical change in flow rate ( $Q$ ) and offers a practical solution in the laboratory?

### Challenge 2: Evaluation of chemical potential energy and the effect of temperature on growth rate (PE and Thermal Impact on Growth Rate)

<b>Context:</b> In microbial cultures (such as *E. coli*), metabolic rate (Metabolic Rate) and growth rate (Growth Rate) depend on the chemical potential energy of the molecular bonds used to create biomass and heat transfer (Thermal Energy).

<b>Question:</b>
Students must use the principles of thermodynamics and work-energy. To analyze the effect of culture temperature on biochemical dynamics.

1. <b>Energy Linkage:</b> Create a derivative relationship. (Differential Relationship) between the metabolic rate of cells ( $\\text{Metabolic Rate}$ ) and the culture temperature ( $T$ ) using the principle that The work done by entropy ( $\\Delta S$ ) and chemical potential energy ( $\\Delta G$ ) are related.
2. <b>Calculation of assumptions (Hypothetical Calculation):</b> Assume that the cell growth rate ( $\\mu$ ) is a function of the change in chemical potential energy of the system ( $\\Delta PE$ ) and temperature ( $T$ ). Calculate that if the temperature is increased by How will the theoretical growth rate ( $\\mu$ ) change?
3. <b>Digital Decision Making:</b> Use calculated energy data to assess how temperature changes affect the structural stability of molecular bonds important to cell protein formation. and provide digital suggestions for adjusting the temperature control in the Bioreactor to maintain maximum growth rate without sacrificing Optimal Energy Efficiency.',
        'summary_table' => '',
        'examples' => [
            '**Topic:** Analysis of work and energy in mixing solutions in a Bioreactor and changing the chemical potential energy of cells.

**Situation:** To grow bacteria in a small bioreactor (100 mL), the culture temperature is controlled at $37.0 \\text{°C}$ Mixing solutions of culture media requires energy in agitation (Agitation) to achieve uniform mass transfer.

**Question:**
Calculate the net work required to stir the solution. and analyze changes in kinetic energy (Kinetic Energy) and chemical potential energy (Chemical Potential Energy) of cells that occur

**Required information:**

1. **Stirring force (F):** Motor system provides average force for rotating and stirring the solution. $F = 50 \\text{ N}$ 
2. **Displacement distance (d):** A rotating blade sweeps through the volume of the flowing solution. $d = 0.01 \\text{ m}$ 
3. **Acceleration (a):** Acceleration rate of the rotating flow. $\\text{a} = 2 \\text{ m/s}^2$ 
4. **Average cell mass ( $m$ ):** The mass of cells in the Bioreactor calculated from the AI Vision System is $m = 50 \\text{ mg} = 0.05 \\text{ kg}$. 
5. **Culture temperature (T):** $37.0 \\text{ °C}$ (used to calculate chemical potential energy)

**Calculations:**

**Step 1: Calculate work done (Work, W)**

The work done by the agitating force is the action of the force in the same direction as the movement:
 $$W = F \\cdot d$$ 
 $$W = 50 \\text{ N} \\cdot 0.01 \\text{ m}$$ 
 $$W = 0.5 \\text{ J}$$ 

**Step 2: Calculate the change in kinetic energy (Change in Kinetic Energy, $\\Delta KE$ )**

The net work done on the system is converted to kinetic energy of the cell:
 $$W_{\\text{net}} = \\Delta KE$$ 
 $$\\Delta KE = 0.5 \\text{ J}$$ 

**Step 3: Calculate the final velocity of the cell (Final Velocity, $v$ )**

Use the kinetic energy formula to find the speed the cell experiences from agitation:
 $$KE = \\frac{1}{2}mv^2$$ 
 $$\\Delta KE = \\frac{1}{2}mv^2$$ 
 $$0.5 \\text{ J} = \\frac{1}{2} (0.05 \\text{ kg}) v^2$$ 
 $$0.5 = 0.025 v^2$$ 
 $$v^2 = \\frac{0.5}{0.025} = 20$$ 
 $$v = \\sqrt{20} \\approx 4.47 \\text{ m/s}$$ 

**Step 4: Analyze chemical potential energy (Chemical Potential Energy, PE)**

In the context of biology The chemical potential energy ( $\\Delta PE$ ) of cells generated during culture depends on thermodynamic equilibrium. (Thermodynamics) which is directly related to temperature ( $T$ ):
 $$\\Delta PE \\propto \\frac{R \\cdot T}{\\text{Activity}} \\quad (\\text{โดยที่ R คือ ค่าคงที่ของอุณหพลศาสตร์})$$ 

Because cultured cells are in a state of equilibrium. (Equilibrium) At a temperature of $37.0 \\text{ °C}$, the change in total chemical potential energy of a system (i.e. the energy of molecular bonds used in metabolism) is determined by the thermodynamic constant under that condition.
 $$\\text{PE}_{\\text{system}} = \\text{Constant} \\cdot T$$ 
 $$\\text{PE}_{\\text{system}} = \\text{Constant} \\cdot 37.0$$

**Microbiology summary:**
The $0.5 \\text{ J}$ work done by agitation is converted into kinetic energy of the cell. $0.5 \\text{ J}$ which is the energy used for movement and transport within the cell. Maintaining the temperature at $37.0 \\text{ °C}$ ensures that the rate of change in chemical potential energy of the cell\'s metabolic process remains consistent with the appropriate metabolic rate (Metabolic Rate), which is an important factor in controlling microbial growth.

---',
        ],
        'exercises' => [
            'โจทย์ปัญหาท้าทาย PBL เพิ่มเติมมีอยู่ในระบบ E-learning'
        ]
    ],
    [
        'title' => 'Gibbs\' Law of Conservation of Energy and Free Energy',
        'description' => 'As a Thai language expert and university teacher We would like to present the content improvements as follows.

---

First law of thermodynamics This is the basic principle of energy conservation. It states that the total energy of a closed system cannot be created or destroyed. But it can change form from one form to another. In the context of biological systems We often consider changes in <b>Gibbs free energy ( $\\Delta G$ )</b> which is an important measure that determines feasibility and naturalness. (spontaneity) of biochemical processes that occur under equilibrium conditions of temperature and pressure (e.g. within a cell), the difference between stored energy and energy that can be used to do work that acts as a driving force (driving force) for metabolism and the synthesis of various substances in living things

The relationship between Gibbs free energy and the enthalpy change ( $\\Delta H$ ) and the entropy change ( $\\Delta S$ ) is described by the equation: $\\Delta G = \\Delta H - T\\Delta S$ This equation suggests that thermodynamic changes do not depend on enthalpy. (heat of reaction) alone But it also depends on the distribution of energy in the system (entropy) and the associated temperature. In open systems such as cells, energy flow control relies on this principle to predict which reactions will occur spontaneously (Exergonic, $\\Delta G < 0$ ) and which reactions will require outside investment (Endergonic, $\\Delta G > 0$ ). Understanding the difference in values $\\Delta G$ is thus the key to understanding the mechanisms of nutrient synthesis and breakdown at the microbiological level.

at the microbiological level Cellular energy management strategies rely on the principles of <b>Energy Coupling</b> by using very energy-exhausting reactions such as adenosine triphosphate (ATP hydrolysis) which has a very negative $\\Delta G$ value (approximately $-57 \\text{ kJ/mol}$ ) to drive energy-demanding (Endergonic) reactions that are the basis of microbial metabolism. The application of this principle of thermodynamics allows us to analyze and predict the direction of flow of metabolic processes occurring in living organisms. and link it with modern microbiology research to design the most appropriate and efficient metabolic pathways.

### Scenario: Calculating the Gibbs free energy of bacterial glucose metabolism.

One type of bacteria (Strain X) was grown in a bioreactor at a constant temperature. $37^{\\circ}\\text{C}$ to synthesize biomass using glucose as an energy source. In the condition of constant temperature and pressure We want to calculate how much the Gibbs free energy changes in the glucose metabolism reaction (Glycolysis).

<b>Required information:</b>

1. <b>Enthalpy change ( $\\Delta H$ ):</b> Standard enthalpy value for glucose metabolism. (breakdown of glucose into $\\text{CO}_2$ and $\\text{H}_2\\text{O}$ ) is $\\Delta H = -2870 \\text{ kJ/mol}$ 
2. <b>Entropy change ( $\\Delta S$ ):</b> The entropy change involved in a reaction is $\\Delta S = -110 \\text{ J/(mol}\\cdot\\text{K)}$ 
3. <b>Temperature ( $T$ ):</b> The temperature of the culture system is $37^{\\circ}\\text{C}$ 
4. <b>Gibbs constant ( $R$ ):</b> $8.314 \\text{ J/(mol}\\cdot\\text{K)}$ 

<b>Question:</b> Calculate the Gibbs free energy ( $\\Delta G$ ) of the glucose metabolism reaction at temperature. $37^{\\circ}\\text{C}$ and specify the nature of the reaction.

---

<b>How to do it (Solution):</b>

<b>Step 1: Convert temperature units</b>

Temperature must be converted from degrees Celsius to Kelvin (K).
 $$T (\\text{K}) = T (^{\\circ}\\text{C}) + 273.15$$ 
 $$T = 37 + 273.15 = 310.15 \\text{ K}$$ 

<b>Step 2: Calculate the product $T\\Delta S$ </b>

 $$\\text{Term 2} = T\\Delta S = (310.15 \\text{ K}) \\times (-110 \\text{ J/(mol}\\cdot\\text{K)})$$ 
 $$\\text{Term 2} = -34,116.5 \\text{ J/mol}$$ 

<b>Step 3: Calculate the Gibbs free energy ( $\\Delta G$ )</b>

Using Gibbs\' equation:
 $$\\Delta G = \\Delta H - T\\Delta S$$ 

*Note: $\\Delta H$ must be converted to the same units as $T\\Delta S$ (joule)*
 $$\\Delta H = -2870 \\text{ kJ/mol} = -2,870,000 \\text{ J/mol}$$ 

 $$\\Delta G = (-2,870,000 \\text{ J/mol}) - (-34,116.5 \\text{ J/mol})$$ 
 $$\\Delta G = -2,870,000 \\text{ J/mol} + 34,116.5 \\text{ J/mol}$$ 
 $$\\Delta G = -2,835,883.5 \\text{ J/mol}$$ 

<b>Step 4: Convert results to kilojoules</b>

 $$\\Delta G = -2,835.88 \\text{ kJ/mol}$$ 

<b>Summary of results:</b>

Since $\\Delta G$ has a negative value ( $\\Delta G < 0$ ), it means that the glucose metabolism reaction of Strain <b>Reactions that occur spontaneously (Exergonic)</b> and will release energy. This is consistent with the principle that energy can be used to drive the biomass synthesis process.

---

## 2. 2 PBL (Problem-Based Learning) challenge questions

These questions are designed to help students integrate their physics knowledge. (thermodynamics) to microbiological data and digital data processing

### Challenge 1: Increasing culture efficiency through energy control (Bioreactor Optimization)

<b>Situation:</b>
The research team is growing yeast in a thermally controlled bioreactor to increase the enzyme production rate. $\\text{X}$, which is an indicator of cell growth.

<b>Experimental information:</b>
From the experiment, it was found that the yeast growth rate increased highest when the culture temperature was $35^{\\circ}\\text{C}$ and the growth rate decreases rapidly at higher temperatures. $38^{\\circ}\\text{C}$ In addition, thermodynamic analysis found that The entropy change ( $\\Delta S$ ) of the cell growth process ( $35^{\\circ}\\text{C}$ ) has values of $\\Delta S_{\\text{growth}} = 50 \\text{ J/(mol}\\cdot\\text{K)}$ and $\\Delta H_{\\text{growth}} = -1500 \\text{ J/mol}$ . 

<b>Mission:</b>
1. Use the principle of $\\Delta G = \\Delta H - T\\Delta S$ to calculate the value $\\Delta G_{\\text{growth}}$ at temperature $35^{\\circ}\\text{C}$ and temperature $38^{\\circ}\\text{C}$ 
2. Explain why the temperature $35^{\\circ}\\text{C}$ is therefore the most suitable temperature to increase the growth rate of yeast. With reference to the relationship between $\\Delta G$ and reaction probability (Spontaneity)
3. As a Digital Microbiology expert, offer guidance on setting up an automatic temperature control system (PID Controller) to maintain the optimum temperature ( $\\Delta G_{\\text{optimal}}$ ) within tolerance limits to maximize production efficiency.

***

### Challenge 2: Processing AI data to predict system stability (AI-Driven Stability Prediction)

<b>Situation:</b>
The Digital Microbiology Laboratory uses a system of sensors (e.g. temperature, $\\text{pH}$ , media flow rate) to monitor cell culture conditions. This information is fed into an artificial intelligence model (AI Model) to predict culture stability.

<b>Information and assumptions:</b>
The AI Model is trained using thermodynamic data. It defines the stability of the system ( $\\text{Stability}$ ) as a function of the Gibbs free energy variation ( $\\Delta G$ ) and temperature fluctuations ( $\\sigma T$ ).

Suppose the AI model calculates the initial stability ( $\\text{Stability}_0$ ) at temperature $37^{\\circ}\\text{C}$ to be equal to $100$ and determines that the stability decreases according to the formula:
 $$\\text{Stability} = \\text{Stability}_0 - k \\cdot |\\Delta G - \\Delta G_{\\text{optimal}}| - f(\\sigma T)$$ 
where $k$ is the response constant and $f(\\sigma T)$ is the temperature fluctuation function.

<b>Mission:</b>
1. Students must configure $\\Delta G_{\\text{optimal}}$ most suitable for bacterial cultivation. (Refer to the hypothesis of the problem) and set the value $k$ appropriate to the specified experimental data.
2. If the sensor system detects that the temperature fluctuation ( $\\sigma T$ ) has increased to $1.5^{\\circ}\\text{C}$ From the reference value ( $37^{\\circ}\\text{C}$ ), calculate the new stability of the system ( $\\text{Stability}_{\\text{new}}$ ).
3. Explain the importance of using thermodynamic principles ( $\\Delta G$ ) in helping AI process and more accurately predict the stability of biological systems in dynamic environments.',
        'summary_table' => '',
        'examples' => [
            '',
        ],
        'exercises' => [
            'โจทย์ปัญหาท้าทาย PBL เพิ่มเติมมีอยู่ในระบบ E-learning'
        ]
    ],
    [
        'title' => 'Applications in modern microbiology',
        'description' => 'Please send me the physics lecture content that you would like to improve first. So that I can continue to improve it to have academic depth. and link it to modern microbiology research with the most precision and elegance according to your expertise.

Once the content has been received I will continue to improve by emphasizing the following principles:

1. <b>Lexical and Syntactic Sophistication:</b> Change from computational lectures (Computational Description) to a phenomenal explanation. (Phenomenological Explanation) using correct and international physics terminology.
2. <b>Bridging the Gap:</b> Links basic physics equations and principles with dynamics and biological states, emphasizing the interpretation of how these laws of physics govern biological processes.
3. <b>Modern Research Context:</b> Presents physics concepts in the context of microbiology research, such as the diffusion of nutrients and the stress response of cells, heat transfer in metabolic systems (Metabolic Heat Transfer) or membrane mechanics (Membrane Mechanics), which are topics that are receiving high interest in computational microbiology. (Computational Microbiology)

<b>Please send the original message</b>

### Challenge 1: Fluid Dynamics for Optimization modeling

<b>Situation:</b> The research team is trying to determine the optimal flow rate for culturing Metabolic Cells, with the goal of increasing cell growth rates without causing damage from shear stress.

<b>Mission:</b>
1. Students must create a mathematical model. (Mathematical Model) that links flow rate ( $Q$ ) and shear force ( $\\tau$ ) occurring in a microfluidics system. The cell of interest is set to have a shear resistance limit ( $\\tau_{crit}$ ) of $5 \\text{ kPa}$. 
2. Use the principles of fluid dynamics. (as per the calculation example above) and the assumption of constant viscosity. To determine the range of flow rates ( $Q$ ) that are safe for cultivation.
3. Design a simulation experiment design process using the calculated data. To recommend the most appropriate flow rate for increasing biological production. By considering the culture temperature factor (for example, the temperature must be controlled at $37^\\circ\\text{C}$ )

<b>To be presented:</b> Model equations, recommended flow rate range, and physics rationale for selecting these values.

### Challenge 2: Using artificial intelligence to analyze microscopic images to predict infection status (AI-driven Image Analysis for Infection Prediction)

<b>Situation:</b> The laboratory uses microscopes and AI systems to analyze images of filaments, or the shape of infected cells. To assess the severity of infection without directly counting cells.

<b>Mission:</b>
1. Students must design a dataset for training an artificial intelligence model (Machine Learning Model) to classify infection status (e.g. severe/moderate/non-infected) from microscopic images.
2. Calculate the statistical correlation between measured physical parameters (e.g., average cell length, cell surface area) and biomarkers used to determine infection status.
3. Simulate the data processing flow from digital images to AI predictions, explaining the role of physics. (Visualization) and Mathematics (statistical analysis) in generating AI decisions

<b>To be presented:</b> A diagram of the data analysis process (Data Pipeline), mathematical formulas used to create indicators, and a discussion of the limitations of using physics data to build biological models.

### 7.4.1 Optical Tweezers: Measuring work at the single molecule level

<b>Optical Tweezers</b> are revolutionary devices that use radiation pressure from an intensely focused laser beam to create a potential energy "trap" that can capture and move micron-sized objects.

* <b>Physical Principle:</b> When the dielectric bead enters the area where the electric field of the laser is highest, It will be drawn into the focal point. This force acts like a flexible spring (F = -kx), where k is the "stiffness" of the trap.
* <b>Measurement:</b> Researchers can bind protein molecules (such as kinesin or RNA polymerase) to the beads. and let it work (walk or copy DNA) by precisely measuring the displacement of the beads from the trap center with a digital sensor. Scientists can calculate the <b>force</b> generated by proteins in real time. And when you multiply it by the distance, you get the <b>work</b> that the molecular machine does in each step!

Experiments with Optical Tweezers have confirmed that one kinesin molecule does approximately 5 x $10^{-20}$ J per ATP molecule, revealing its remarkable efficiency.

### 7.4.2 Calorimetry and IoT: Measuring the economics of cells

<b>Isothermal Titration Calorimetry (ITC)</b> is a biophysical technique that measures the heat energy ($\\Delta$ H) that occurs when two types of molecules bind directly together.

* <b>Principle of operation:</b> One substance (ligand) is titrated into a solution of another substance. (macromolecule) in a sample room with precisely controlled temperature. The unit measures the power required to maintain a constant temperature relative to a reference room. which is equal to the rate of release or absorption of heat of the reaction.
* <b>Information obtained:</b> From the heat graph obtained We can calculate all the thermodynamic values of the binding: <b> $\\Delta$ H</b> (enthalpy), <b>K_a</b> (binding constant), and then calculate <b> $\\Delta$ G</b> and <b> $\\Delta$ S</b>.
* <b>Connectivity to IoT:</b> Modern ITC machines can be automated and connected to a laboratory information management system (LIMS) over a network. This makes it possible to track and analyze the binding energies of hundreds of drugs per day. and send the data to the cloud for researchers to access from anywhere.

### 7.4.3 FRET: A ruler for measuring energy in living cells.

<b>Fluorescence Resonance Energy Transfer (FRET)</b> is a digital imaging technique that uses the principle of non-radiative energy transfer between two fluorescent molecules (donor and acceptor) to act as "Nanometer level ruler"

* <b>Physics Principle:</b> When the donor is stimulated by light, if the acceptor is very close (1-10 nm), energy from the donor is transferred to the acceptor, causing the acceptor to emit light instead. The efficiency of this energy transfer depends on the distance to the power of six (1/R $^{6}$ ), making it extremely sensitive to changes in distance.
* <b>Application:</b> Researchers can attach donor and acceptor tags to different parts of a protein. When the protein changes its conformation (such as when binding to a drug or substrate), the distance between the tags changes, causing the FRET signal to change, allowing scientists to "see" the change in potential energy of the protein in living cells in real time.',
        'summary_table' => '',
        'examples' => [
            'เนื้อหาเชิงคำนวณขั้นสูงจะนำเสนอในชั้นเรียน'
        ],
        'exercises' => [
            'โจทย์ปัญหาท้าทาย PBL เพิ่มเติมมีอยู่ในระบบ E-learning'
        ]
    ],
    [
        'title' => 'Artificial intelligence (AI) in energy drug design',
        'description' => 'Drug Discovery in the context of microbiology and pharmacology relies on a deep understanding of intermolecular interactions. The key to this discovery is understanding <b>Binding Free Energy, $\\Delta G_{bind}$ </b> between the drug molecule (Ligand) and the target protein (Target Protein). This optimal $\\Delta G_{bind}$ value determines the efficacy and specificity of the drug. This is an extremely complex physicochemical challenge. This is because the dynamics of a system involving quantum levels of repulsive and attractive forces must be considered. and the water environment in biological systems

To solve this problem Molecular Dynamics (MD) simulations are based on the principles of Newtonian physics and quantum mechanics. It has been used as a fundamental tool to understand the mobility and interactions of proteins and ligands. However, calculating $\\Delta G_{bind}$ directly from MD requires enormous computational resources and is time consuming. Artificial intelligence and machine learning (AI/ML) research has therefore played an important role. By using deep learning techniques to create <b>Scoring Functions</b> that can learn the relationship between molecular structure and binding energy from large amounts of experimental data and quantum data. Make it possible to estimate $\\Delta G_{bind}$ of millions of compounds quickly and accurately. This greatly reduces the limitations of laboratory-scale compound screening.

Additionally, to advance to a higher level is to use <b>Generative AI</b> which is not only used to screen existing compounds But it can also act as a tool. <b>De Novo Design</b> New drug molecular structures that has the free energy properties of optimal binding to a given target protein. Using Generative AI in this way will allow us to explore the complex design space and efficiently create potential drug candidates for important biological targets. This speeds up the drug discovery process. and lead to the development of new antimicrobial or bioactive substances. For fighting germs in leaps and bounds

## 2. PBL (Problem-Based Learning) challenges

These challenges are designed to allow students to integrate their knowledge of systems physics (MD) and AI/ML applications in the context of microbiology and drug discovery laboratories.

### Challenge 1: Scoring Function Design for AI Data Processing

<b>Laboratory context:</b> The research team is simulating the interaction between an enzyme protein and an inhibitor, a target molecule that inhibits bacterial growth. (Microbiology target) MD simulations provide information about the dynamic structure of a system. But converting information about the movement of atoms into values $\\Delta G_{\\text{bind}}$ Directly takes too long.

<b>Mission:</b>
Students must design and build <b>Scoring Function</b> for AI/ML to predict the binding ability ( $\\Delta G_{\\text{bind}}$ ) of thousands of drug compounds. using existing MD simulation data

<b>Questions for students:</b>
1. <b>Defining parameters (Parameterization):</b> What physics parameters (e.g. potential energy, volume change, hydrogen bond measurements) would be most appropriate to convert atomic motion data in MD into input for an ML model?
2. <b>Entropy Handling (Entropy Handling):</b> Because MD provides kinetic energy information. But entropy information is lacking. How can you use statistical data (e.g., analysis of atomic position fluctuations) to estimate binding entropy? Identify the mathematical challenges in creating solving equations. The most accurate $T\\Delta S$
3. <b>Performance Evaluation:</b> Design a method to measure the performance of the created scoring function. By comparing the predicted results with actual laboratory data (such as the $IC_{50}$ value of an inhibitor) using what statistical indicators?

### Challenge 2: Generative AI data processing for novel drug design (Generative Design for Novel Molecules)

<b>Laboratory context:</b> The team wants to use Generative AI to design new drug molecule structures that have never been seen before. which must meet structural constraints and have the best $\\Delta G_{\\text{bind}}$ value for the target protein involved in bacterial drug resistance.

<b>Mission:</b>
Using the concept of Generative AI to design new drug molecular structures with energy and structural limitations

<b>Questions for students:</b>
1. <b>Search Space Definition:</b> How do you define the boundaries of the search space for the new drug molecule that AI will create? (e.g., limiting the number of atoms, controlling structural flexibility, or using quantum chemical (QM) simulations to determine the probability of an optimal structure before MD simulations).
2. <b>Creating structural balance (Structural Optimization):</b> When AI can create new drug molecular structures You will use physics principles (e.g. bond tension, atomic potential energy) to investigate and optimize the structure for maximum energy stability. Before sending it into a full MD simulation? Explain the relationship between energetic restructuring and molecular dynamics.
3. <b>Biological Outcome Linkage:</b> Explain how we will use AI to predict the relationship between the free energy of binding ( $\\Delta G_{\\text{bind}}$ ) and an observed microbiological outcome (such as bacterial inhibition rate or ability to resist drugs) how? Emphasizes the importance of using multimodal data (structural, energetic, and biological experimental data).',
        'summary_table' => '',
        'examples' => [
            '**Topic:** Estimating the free energy of binding ( $\\Delta G_{\\text{bind}}$ ) using Potentials parametric analysis and AI correction.

**Situation:**
We want to estimate the free energy of binding ( $\\Delta G_{\\text{bind}}$ ) between a ligand and a target protein using data from molecular dynamics simulation results (MD) and using a scoring function learned from experimental data.

**Required information:**
* **System:** Simulation of the movement of target proteins and ligands in an aqueous environment (Solvent).
* **Energy calculated from MD (Interaction Energy, $E_{\\text{interaction}}$ ):** $-15.2 \\text{ kcal/mol}$ 
* **Potential Energy of the System, $U$ ):** $35.0 \\text{ kcal/mol}$ 
* **Working volume (Work/Volume change):** $\\Delta V = 0.15 \\text{ \\AA}^3$ 
* **Entropic Correction (Entropy Penalty, $T\\Delta S$ ):** $-5.5 \\text{ kcal/mol}$ (from statistical estimation from ML data)
* **System temperature ( $T$ ):** $310 \\text{ K}$ 

**Question:**
Calculate the free energy of binding ( $\\Delta G_{\\text{bind}}$ ) of the ligand with the target protein. Using the principles of thermodynamics and indicate how this calculation demonstrates the role of AI in resolving MD uncertainty.

**Calculations:**

**Step 1: Calculate the initial binding free energy ( $\\Delta E$ ):**
The free energy obtained from direct molecular dynamics simulations is:
 $$\\Delta E = U_{\\text{complex}} - U_{\\text{protein}} - U_{\\text{ligand}}$$ 
In the context of binding, we are interested in the total free energy of the system\'s dynamics:
 $$\\Delta G_{\\text{bind}} \\approx E_{\\text{interaction}} + \\Delta G_{\\text{correction}}$$ 

**Step 2: Entropy Correction (Gibbs Free Energy Correction):**
We must add a thermodynamic correction to include the effects of entropy ( $\\Delta S$ ) and temperature ( $T$ ):
 $$\\Delta G_{\\text{bind}} = E_{\\text{interaction}} + \\Delta G_{\\text{correction}}$$ 
 $$\\Delta G_{\\text{correction}} = -T\\Delta S$$ 

Substitute the value:
 $$\\Delta G_{\\text{correction}} = -(310 \\text{ K}) \\times (-5.5 \\text{ kcal/mol})$$ 
 $$\\Delta G_{\\text{correction}} = +1705 \\text{ kcal/mol}$$ 

**Step 3: Calculate final $\\Delta G_{\\text{bind}}$ value:**
 $$\\Delta G_{\\text{bind}} = E_{\\text{interaction}} + \\Delta G_{\\text{correction}}$$ 
 $$\\Delta G_{\\text{bind}} = (-15.2 \\text{ kcal/mol}) + (1705 \\text{ kcal/mol})$$ 
 $$\\mathbf{\\Delta G_{\\text{bind}} = 1689.8 \\text{ kcal/mol}}$$ 

**Analysis Summary:**
The calculated $\\Delta G_{\\text{bind}}$ value ( $\\approx 1690 \\text{ kcal/mol}$ ) is very high (positive energy), indicating binding in this simulated state. **Thermodynamically not possible** In fact, a positive $\\Delta G_{\\text{bind}}$ value indicates that the ligand will not be able to stably and efficiently bind to the target protein under these simulated conditions.

**Role of AI in adjustment:**
In this example, AI/ML has played an important role in **Adjust the kinetic uncertainty (Kinetic Uncertainty)** and **Correct the incompleteness of the data (Data Imputation)** which allows us to evaluate $\\Delta G_{\\text{correction}}$ is a thermodynamic component that is difficult to measure directly from traditional MD simulations. A scoring function learned from experimental data (ML Scoring Function) acts as an error filter that allows for much higher accuracy in predicting thermodynamic results.

---',
        ],
        'exercises' => [
            'โจทย์ปัญหาท้าทาย PBL เพิ่มเติมมีอยู่ในระบบ E-learning'
        ]
    ],
    [
        'title' => 'Applied Physics Tri-Integration: Microbiology, Environment, and Home Economics (Applied Physics Tri-Integration)',
        'description' => 'Work and Energy controls the transformation laws and work of natural forces through the analysis of power parameters.

### Applications in microbiology (Microbiology Application)
Evaluation of the chemical and biological free energy dynamics of energy storage in ATP (Adenosine Triphosphate) molecules within cellular respiration and solute transport by charge repulsion.

### Applications in environmental science (Environmental Science Application)
Analysis of the resultant kinetic energy efficiency of the circulating air mass in rotating wind turbine blades (wind energy calculation) and the ability to convert solar photons into electricity in solar cells (solar cell efficiency).

### Home Economics Application
Evaluation of the thermal energy efficiency of a smart induction cooktop, which transmits electromagnetic waves to induce heat directly on the pan metal. Reduces heat radiation into the ambient air better than normal electric coil stoves.

## 2. 2 PBL (Problem-Based Learning) challenge questions

### Challenge 1: Calculating the limits of actual energy produced by wastewater treatment plant solar panels.
<b>Situation:</b> A water treatment plant project wants to install an area-scale solar panel system. $150 \\text{ m}^2$ to supply power to a large water pump. 
<b>Task:</b> Have students calculate the maximum electrical energy produced per day. (Assume constant sunlight shines for 6.0 hours per day with energy intensity $800 \\text{ W/m}^2$ ) If the solar panel has a net energy conversion efficiency $18\\%$ 

### Challenge 2: Developing and measuring the efficiency of a smart high-heat boiler to reduce electrical energy loss.
<b>Situation:</b> The kitchen equipment development department wants to compare and find the strengths of energy-efficient pressure cookers in order to reduce restaurant electricity costs. 
<b>Mission:</b> Have students test the model and calculate the energy consumption compared to traditional boiling. and summarizes guidelines for installing temperature sensors to control electricity using artificial intelligence.',
        'summary_table' => '',
        'examples' => [
            'Example 7.3 A smart induction cooker uses 1800 watts of power and can make 1.20 kilograms of water at the initial temperature. $20.0^{\\circ}\\text{C}$ heats up until boiling at $100.0^{\\circ}\\text{C}$ in 5.0 minutes. Calculate the energy efficiency of this electric stove.

How to do it: First, calculate the accumulated heat that the water receives to increase its temperature ( $Q$ )
 $$Q = mc\\Delta T \\quad\\quad\\quad\\quad (7.21)$$ 
 where $c$ is the specific heat capacity of water equal to $4186 \\text{ J/kg}\\cdot\\text{K}$ 
 Substitute the values $m = 1.20 \\text{ kg}$ , $c = 4186 \\text{ J/kg}\\cdot\\text{K}$ and $\\Delta T = 100.0 - 20.0 = 80.0^{\\circ}\\text{C}$ to get
 $$Q = 1.20 \\times 4186 \\times 80.0 = 401,856 \\text{ J}$$ 
 Second, calculate the total electric power fed into the system ( $E_{in}$ ) in 5.0 minutes (convert to seconds: $5.0 \\times 60 = 300 \\text{ s}$ ).
 $$E_{in} = P \\times t \\quad\\quad\\quad\\quad (7.22)$$ 
 instead of electric power $P = 1800 \\text{ W}$ will get
 $$E_{in} = 1800 \\times 300 = 540,000 \\text{ J}$$ 
 Calculate energy efficiency (Efficiency, $\\eta$ )
 $$\\eta = \\frac{Q}{E_{in}} \\times 100\\% = \\frac{401,856}{540,000} \\times 100\\% \\approx 74.42\\% \\quad\\quad\\quad\\quad (7.23)$$ 
 That is, a smart induction induction cooker has an energy efficiency of boiling hot water equal to $74.42\\%$',
        ],
        'exercises' => [
            'โจทย์ปัญหาท้าทาย PBL เพิ่มเติมมีอยู่ในระบบ E-learning'
        ]
    ],
    [
        'title' => 'Exercises at the end of the chapter (revised)',
        'description' => 'Please specify the physics lecture content that you would like to improve. So that I can continue to improve it to have the academic depth you desire. as well as being connected to modern microbiology research in the most appropriate and elegant way.

### Exercises according to OBE guidelines

<b>Expected Learning Outcomes:</b> Students will be able to apply biological thermodynamics concepts to analyze systems in microbiology. and explains the working principles of modern biophysical technology used to measure work and energy.

1. <b>(New)</b> In experiments with Optical Tweezers, it was found that a force of 5 pN is required to stop the enzyme RNA Polymerase (stall force). If the enzyme uses the energy from breaking one NTP phosphate bond (equivalent to ATP, ~5 x $10^{-20}$ J) to move forward one base (0.34 nm), calculate (a) the work the enzyme does to overcome the maximum resistance in one step, and (b) Thermodynamic efficiency of this enzyme
2. <b>(New)</b> ITC trial of new antibiotic that binds to bacterial proteins yields $\\Delta$ H = -20 kJ/mol and $\\Delta$ G = -45 kJ/mol at 25°C Calculate the entropy change (T $\\Delta$ S) of this combination. Is this binding driven primarily by enthalpy or entropy? Explain the meaning
3. <b>(New)</b> Researchers design FRET biosensor to detect protease activity. It creates a short protein chain with a donor and an acceptor on each end. When the protein is cut, the FRET signal disappears. Explain how the change in potential energy of this system is related to the measured signal.

### Skills training according to STEAM Education guidelines

<b>Activity: Analyze protein energy using AI</b>

* <b>Technology & Science:</b> Have students use an AI-powered <b>Molecular Docking</b> web server (e.g. SwissDock, AutoDock Vina online) to simulate the binding of a known drug (e.g. aspirin) to a target protein (e.g. COX-1) and analyze the results. which usually reports values <b>Predictable Binding Energy</b>
* <b>Art & Math:</b> Create a 3D image of the coupling results. (drugs in protein-binding sites) using molecular visualization programs (e.g. PyMOL, ChimeraX) and presenting the energy data in an easy-to-understand graphical format. To compare many types of drugs

### Exercises according to PBL guidelines

<b>Problem Scenario:</b> You are a bioengineer on a team that is trying to increase productivity. <b>Bioethanol</b> from biomass (cellulose). The bottleneck is that the cellulase enzyme used to break down cellulose is slow and inefficient.

* <b>Leading question:</b>
 1. The process of breaking down cellulose into glucose is valuable. $\\Delta$ Is G positive or negative? Why use enzymes?
 2. Your team wants to select cellulase enzymes from a variety of microorganisms that are more heat tolerant. How can you use the <b>ITC</b> technique to compare the thermodynamic stability of these enzymes?
 3. It is hypothesized that some enzymes "walk" along the cellulose chain similar to kinesin. How would you propose using <b>Optical Tweezers</b> to test this hypothesis and measure the performance of each enzyme?
 4. After selecting the best enzyme The team wants to improve it further using <b>creative AI</b>. How would you explain to investors that AI will help design a new generation of enzymes that have How can <b>Activation Energy</b> be lower and work faster?

---

### Chapter References

1. <b>Serway, R. A., & Jewett, J. W.</b> (2019). *Physics for Scientists and Engineers with Modern Physics* (10th ed.). Cengage Learning. (Chapter 7: Energy of a System & Chapter 8: Conservation of Energy).
2. <b>Phillips, R., Kondev, J., Theriot, J., & Garcia, H.</b> (2012). *Physical Biology of the Cell* (2nd ed.). Garland Science. (Chapter 5: Mechanical and Chemical Equilibrium in the Living Cell).
3. <b>Nelson, P.</b> (2014). *Biological Physics: Energy, Information, Life*. W. H. Freeman. (Energy in Biological Systems).
4. <b>Neuman, K. C., & Block, S. M.</b> (2004). Optical trapping. *Review of Scientific Instruments*, 75(9), 2787-2809.
5. <b>Freire, E., et al.</b> (1990). Isothermal titration calorimetry. *Analytical Chemistry*, 62(18), 950A-959A.
6. <b>Jumper, J., et al.</b> (2021). Highly accurate protein structure prediction with AlphaFold. *Nature*, 596(7873), 583-589.
7. <b>Roy, R., et al.</b> (2008). A practical guide to single-molecule FRET. *Nature Methods*, 5(6), 507-516.

---',
        'summary_table' => '',
        'examples' => [
            'เนื้อหาเชิงคำนวณขั้นสูงจะนำเสนอในชั้นเรียน'
        ],
        'exercises' => [
            'โจทย์ปัญหาท้าทาย PBL เพิ่มเติมมีอยู่ในระบบ E-learning'
        ]
    ],
];
