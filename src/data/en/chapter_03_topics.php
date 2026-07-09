<?php

// Auto-generated from Markdown
$chapter_03_topics = [
    [
        'chapter_title' => 'Kinetics: Decoding Motion in the Microbial Digital World',
        'title' => 'Kinematics: The digital language of motion',
        'description' => '***

***

<b>Kinematics</b> is a basic branch of physics that deals with describing the movement of objects without considering the forces that cause that movement. which in the era of computational biology (Computational Biology) Kinetics has served as a quantitative language. (Quantitative Language) necessary to transform physical phenomena and the movement of living things into data sets that can be measured, processed, and analyzed. in microbiology Understanding this kinetics is critical for analyzing the dynamics of cell motility and the physiological responses of microorganisms. It is the cornerstone of modern microbiology research.

The core concepts of kinematics are applied to determine cell state and motion in digital imaging systems. The position (Position, $\\mathbf{r}$ or $\\mathbf{x}, \\mathbf{y}, \\mathbf{z}$ ) of each cell is converted to coordinates in the reference frame of the digital microscope system. And in advanced techniques such as Digital Holographic Microscopy (DHM), this ability to extract positions in three dimensions in real time allows researchers to precisely map the distribution and movement of groups of cells. Displacement ( $\\Delta\\mathbf{r}$ ) is the vector that connects the initial and final positions of cells during a given time period ( $t_1$ to $t_2$ ), which is the basis for calculating velocity. while velocity ( $\\mathbf{v}$ ), which is calculated from the rate of change of displacement over time ( $\\mathbf{v} = \\Delta\\mathbf{r} / \\Delta t$ ), indicates the direction and speed of an organism\'s movement. While acceleration ( $\\mathbf{a}$ ) calculated from the rate of change of velocity ( $\\mathbf{a} = \\Delta\\mathbf{v} / \\Delta t$ ) describes the change in velocity. This is particularly important in explaining biomechanical mechanisms such as random walk or changes in direction of bacterial movement (e.g. "tumbling" or biological processes involved in spore movement). This makes kinetics an important tool for deeply understanding the molecular and cellular dynamics of microorganisms.

---

### Problem: Analysis of cell movement in a controlled flow system (DHM Data Analysis)

<b>Situation:</b>
Researchers are using Digital Holographic Microscopy (DHM) to track the movement of *E. coli* cells in flow cell media to study cell dynamics under different flow conditions. 3D position data ( $x, y, z$ ) of cell foci are recorded at specified time intervals.

<b>Required information:</b>
Provides information about the location of the center of the cell. (in micrometers, $\\mu\\text{m}$ ) at various times (in seconds, s)
| Time ( $t$ ) (s) | Position $x$ ( $\\mu\\text{m}$ ) | Position $y$ ( $\\mu\\text{m}$ ) | Position $z$ ( $\\mu\\text{m}$ ) |
| :-----------: | :-------------------------: | :-------------------------: | :-------------------------: |
| $t_1 = 0$ | $10.0$ | $5.0$ | $20.0$ |
| $t_2 = 5$ | $15.5$ | $8.0$ | $21.5$ |
| $t_3 = 10$ | $22.0$ | $11.5$ | $23.0$ |

<b>Question:</b>
Calculate the average velocity and average acceleration on each axis (x, y, z) during the given time period.

<b>How to do it:</b>

<b>Step 1: Calculate the displacement. (Displacement, $\\Delta$ )</b>

Displacement is the change in position between two time periods: $\\Delta x = x_2 - x_1$ 

1. <b>Displacement in the axis $x$ ( $\\Delta x$ ):</b>
 $$\\Delta x = x(t_3) - x(t_1) = 22.0\\ \\mu\\text{m} - 10.0\\ \\mu\\text{m} = 12.0\\ \\mu\\text{m}$$ 

2. <b>Displacement in the axis $y$ ( $\\Delta y$ ):</b>
 $$\\Delta y = y(t_3) - y(t_1) = 11.5\\ \\mu\\text{m} - 5.0\\ \\mu\\text{m} = 6.5\\ \\mu\\text{m}$$ 

3. <b>Displacement in the axis $z$ ( $\\Delta z$ ):</b>
 $$\\Delta z = z(t_3) - z(t_1) = 23.0\\ \\mu\\text{m} - 20.0\\ \\mu\\text{m} = 3.0\\ \\mu\\text{m}$$ 

<b>Step 2: Calculate elapsed time ( $\\Delta t$ )</b>

 $$\\Delta t = t_3 - t_1 = 10\\ \\text{s} - 0\\ \\text{s} = 10\\ \\text{s}$$

<b>Step 3: Calculate average velocity (Average Velocity, $v$ )</b>

Average velocity is the rate of displacement per time: $v = \\frac{\\Delta x}{\\Delta t}$ 

1. <b>Average speed in the shaft $x$ ( $v_x$ ):</b>
 $$v_x = \\frac{\\Delta x}{\\Delta t} = \\frac{12.0\\ \\mu\\text{m}}{10\\ \\text{s}} = 1.2\\ \\mu\\text{m}/\\text{s}$$ 

2. <b>Average speed in the shaft $y$ ( $v_y$ ):</b>
 $$v_y = \\frac{\\Delta y}{\\Delta t} = \\frac{6.5\\ \\mu\\text{m}}{10\\ \\text{s}} = 0.65\\ \\mu\\text{m}/\\text{s}$$ 

3. <b>Average speed in the shaft $z$ ( $v_z$ ):</b>
 $$v_z = \\frac{\\Delta z}{\\Delta t} = \\frac{3.0\\ \\mu\\text{m}}{10\\ \\text{s}} = 0.3\\ \\mu\\text{m}/\\text{s}$$ 

<b>Step 4: Calculate average acceleration (Average Acceleration, $a$ )</b>

Average acceleration is the rate of change of velocity over time: $a = \\frac{\\Delta v}{\\Delta t}$ 

*Note: To calculate acceleration We must first calculate the velocity occurring at the point $t_2$*

1. <b>Average speed in the shaft $x$ and $y$ at the point $t_2 = 5\\ \\text{s}$ :</b>
 $$\\Delta x_{1 \\to 2} = 15.5 - 10.0 = 5.5\\ \\mu\\text{m}$$ 
 $$\\Delta y_{1 \\to 2} = 8.0 - 5.0 = 3.0\\ \\mu\\text{m}$$ 
 $$v_{x, (t_1 \\to t_2)} = \\frac{5.5\\ \\mu\\text{m}}{5\\ \\text{s}} = 1.1\\ \\mu\\text{m}/\\text{s}$$ 
 $$v_{y, (t_1 \\to t_2)} = \\frac{3.0\\ \\mu\\text{m}}{5\\ \\text{s}} = 0.6\\ \\mu\\text{m}/\\text{s}$$ 

2. <b>Average speed in the shaft $x$ and $y$ at point $t_3 = 10\\ \\text{s}$ :</b>
 $$\\Delta x_{2 \\to 3} = 22.0 - 15.5 = 6.5\\ \\mu\\text{m}$$ 
 $$\\Delta y_{2 \\to 3} = 11.5 - 8.0 = 3.5\\ \\mu\\text{m}$$ 
 $$v_{x, (t_2 \\to t_3)} = \\frac{6.5\\ \\mu\\text{m}}{5\\ \\text{s}} = 1.3\\ \\mu\\text{m}/\\text{s}$$ 
 $$v_{y, (t_2 \\to t_3)} = \\frac{3.5\\ \\mu\\text{m}}{5\\ \\text{s}} = 0.7\\ \\mu\\text{m}/\\text{s}$$ 

| Quantity | Calculated value | Unit |
| :--- | :--- | :--- |
| Average speed $v_x$ | $1.2$ | $\\mu\\text{m}/\\text{s}$ |
| Average speed $v_y$ | $0.65$ | $\\mu\\text{m}/\\text{s}$ |
| Average speed $v_z$ | $0.3$ | $\\mu\\text{m}/\\text{s}$ |
| Average acceleration $a_x$ | $0.04$ | $\\mu\\text{m}/\\text{s}^2$ |
| Average acceleration $a_y$ | $0.02$ | $\\mu\\text{m}/\\text{s}^2$ |

---

## 2. PBL (Problem-Based Learning) challenges

These problems are designed to allow students to apply kinetic principles to the design and analysis of real data occurring in a microbiology laboratory.

### Challenge 1: Cell dynamics simulation under flow and AI processing

<b>Laboratory context:</b>
The team is studying the growth and movement of the bacterium *Bacillus subtilis* in a controlled flow system with different flow rates and using an AI system to process the images to track cell positions in real time.

<b>Problem:</b>
Students will design a kinetic model to predict how cells will move when the flow rate of the culture medium changes. and analyze the relationship between the acceleration of movement and the growth rate of biomass.

<b>Things to do:</b>

1. <b>Hypotheses Creation:</b> Create basic kinematic equations ( $x(t), v(t), a(t)$ ) to describe cell motion based on various flow assumptions (e.g. constant flow, linear increasing flow).
2. <b>Data analysis:</b> Assume a time-series position data from a digital microscope system ( $x, y$ ) recorded over a period of 30 minutes under different flow conditions.
3. <b>Application of AI:</b> Have students consider whether the calculated average acceleration fluctuation ( $a$ ) is related to the accuracy of determining the cell size (Cell Size) that AI can detect.
4. <b>Summary of results:</b> Analyze that the change in acceleration in the axis How does $x$ (which is linked to flow direction) affect estimates of biomass growth rates ( $M$ ) calculated from images? and present the analysis results in the form of a scatter plot (Scatter Plot).

<b>Focused skills:</b> Mathematical modeling, time series data analysis, linking physics with AI image processing.

***

### Challenge 2: Controlling culture conditions to improve spore kinetics (Spore Kinematics)

<b>Laboratory context:</b>
Study of the dynamics of spores (Spores) that are stimulated to move or be shot out of cells (Ejection) under controlled temperature and pressure. This is a phenomenon that requires changes in kinetic energy.

<b>Problem:</b>
The research team wanted to control the movement of the spores to achieve the most efficient ejection. By controlling the speed and inertia of the spores.

<b>Things to do:</b>

1. <b>Parameter Settings:</b> Define the kinematics equations for spore movement under fluid resistance.
2. <b>Experimental design:</b> Design a set of experiments to find the relationship between the flow rate of the culture medium (Flow Rate) and the acceleration (Acceleration) of the expelled spores.
3. <b>Result Analysis:</b> Analyze the relationship between physical variables (Flow Rate) and observed results. (Acceleration) to find the most appropriate point to control the expulsion process to achieve maximum acceleration without damaging the spore structure.

<b>Objective:</b> To understand how external forces (such as flow rate) affect particle movement. and can use the principles of mechanics to control biological phenomena at the microscopic level.',
        'summary_table' => '',
        'examples' => [
            '',
        ],
        'exercises' => [
            'โจทย์ปัญหาท้าทาย PBL เพิ่มเติมมีอยู่ในระบบ E-learning'
        ]
    ],
    [
        'title' => 'Motion with constant acceleration and basic equations',
        'description' => 'The equations of motion with constant acceleration are the cornerstone of classical mechanics. It is a fundamental tool for modeling and predicting the behavior of physical systems under controlled conditions. In the context of biological sciences and microbiology These equations are not limited to physical motion. But it also extends the scope to understanding transport phenomena and fluid dynamics, which are key to explaining nutrient movement, diffusion, and ion transport within cells and in microsystems.

An in-depth understanding of these equations is critical in analyzing complex microbiological phenomena, for example the movement of particles or molecules within a solution. This can be applied to understanding the process of nutrient and waste diffusion in the microbial environment. In addition, the movement of ions in the electric field is uniform. (Electrophoresis), which is a phenomenon related to the movement of electric charges of molecules or particles within the cell membrane. It relies on the principles of force and acceleration described in these equations. This is so that we can create accurate mathematical models to predict movement rates and biological responses.

Therefore, the equations of motion with constant acceleration act as a bridge between the principles of pure physics and the phenomena of biophysics and microbiology. Applying this knowledge allows researchers to develop models to understand cell migration, infection spread behavior, and the response of organisms to changes in the physical environment. This opens the door to discovering the fundamental mechanisms that drive modern biological activity at the microscopic level.

---

## 2. 2 PBL (Problem-Based Learning) challenge questions

These challenges focus on integrating kinetic knowledge with data processing from microbiology and artificial intelligence (AI) systems.

### Challenge 1: Flow Dynamics Modeling for Cultivation Optimization

<b>Context:</b> In the Digital Microbiology laboratory, a stirrer is used to control the flow rate of the culture medium fed into the culture container. To ensure that cells are distributed evenly (Homogeneous Distribution), cell distribution data were measured by an automatic microscope system (AI-based Image Analysis).

<b>Question:</b>
Students received a dataset of cell particle movement ($X$ and $Y$ coordinates) obtained from image processing of bacterial cells within the culture vessel over time. $T$ (total time) Assume cell motion obeys the kinematic equation of constant acceleration:
 $$X(t) = X_0 + ut + \\frac{1}{2}at^2$$ 
 $$Y(t) = Y_0 + vt$$ 

Have students:
1. Set the values $u$ (initial velocity) and $a$ (constant acceleration) that are appropriate for the mixing conditions that require the most uniform distribution in the culture (set 3 different sets of $u$ and $a$).
2. Use kinetic equations to model cell movement over time. $T$ for each value set $u$ and $a$ 
3. Use the simulation results to propose Optimal "feeding parameters" (Flow Rate) To reduce the variation in distribution of cell populations (Variance of Distribution)

<b>Learning Goal:</b> Have students use mathematics to create a predictive model to improve the actual farming process. It links the physics of motion with microbiological control.

### Challenge 2: AI Data Processing for Growth Monitoring (AI Tracking for Growth Monitoring)

<b>Context:</b> To study cell growth rate (Growth Rate), we used a microscope equipped with an Object Tracking System, where the AI ​​system processes the position of each cell. and calculate the average speed of movement in each period.

<b>Question:</b>
Assume the growth of the bacterial cell population during 4 hours of culture. can be approximated to a form of motion with constant acceleration (Kinematic Motion) given:
* $u$ is the initial growth rate of the cell population (Growth Initial Rate).
* $a$ is the acceleration rate of cell population growth (Growth Acceleration Rate).
* $t$ is the culture time. (unit is hours)

Given that:
* initial growth ( $u$ ) = $0.5 \\text{ mm/hr}$ 
* Accelerated growth rate ( $a$ ) = $0.1 \\text{ mm/hr}^2$ 
* Culture time ( $t$ ) = $4 \\text{ hr}$ 

Calculate:
1. Growth rate of the final cell population ( $v$ ) at time $t=4 \\text{ hr}$ 
2. Total distance traveled by the cell population ( $\\Delta x$ ) during 4 hours.
3. If the calculated value from this kinematic equation There is an error (Error) $5\\%$ in the actual data. How will students use mathematical principles to evaluate the reliability of this result? And propose ways to improve AI algorithms to reduce prediction errors (Error Reduction Strategy)?

<b>Learning Goal:</b> Students will use physics to interpret and validate data obtained from AI (Data Validation) models and develop an understanding of the relationship between physical variables and microbiological data analysis.',
        'summary_table' => '',
        'examples' => [
            '**Situation:** Study of the distribution of bacterial cells in culture media under Stirred Mixing using the principle of constant acceleration movement. To predict the distribution of the population of cells being fed into it.

**Question:**
Bacterial cells of average size $1.5 \\mu m$ is fed into the culture medium solution with a flow rate (Flow Rate, $u$ ) equal to $5 \\text{ mm/s}$ and begins to move under constant acceleration of the fluid. (Acceleration, $a$ ) is equal to $0.1 \\text{ mm/s}^2$ Calculate the distance the cell ( $\\Delta x$ ) will travel after $t = 60 \\text{ s}$ and the final velocity ( $v$ ) of the cell during that time.

**Calculations:**

**Set variables:**
* Initial speed ( $u$ ) = $5 \\text{ mm/s}$ 
* Acceleration ( $a$ ) = $0.1 \\text{ mm/s}^2$ 
* Time ( $t$ ) = $60 \\text{ s}$ 

**a. Calculate the final velocity ( $v$ ) using Equation 1:**
 $$v = u + at$$ 
 $$v = 5 + (0.1) \\times (60)$$ 
 $$v = 5 + 6$$ 
 $$\\mathbf{v = 11 \\text{ mm/s}}$$ 

**B. Calculate the distance traveled ( $\\Delta x$ ) using Equation 3:**
 $$\\Delta x = ut + \\frac{1}{2}at^2$$ 
 $$\\Delta x = (5) \\times (60) + \\frac{1}{2} \\times (0.1) \\times (60)^2$$ 
 $$\\Delta x = 300 + \\frac{1}{2} \\times (0.1) \\times 3600$$ 
 $$\\Delta x = 300 + 0.05 \\times 3600$$ 
 $$\\Delta x = 300 + 180$$ 
 $$\\mathbf{\\Delta x = 480 \\text{ mm}}$$ 

**Results:**
Bacterial cells can move a distance. $\\mathbf{480 \\text{ mm}}$ under time $60 \\text{ s}$ and has a final velocity $\\mathbf{11 \\text{ mm/s}}$ 

***',
        ],
        'exercises' => [
            'โจทย์ปัญหาท้าทาย PBL เพิ่มเติมมีอยู่ในระบบ E-learning'
        ]
    ],
    [
        'title' => 'Projectile motion: from spores to AI analysis',
        'description' => 'The study of fungal spore dispersal via the ballistic spore dispersal mechanism is based on the classical physics of projectile motion, which typically relies on the analysis of the components of constant velocity horizontal motion. and vertical motion under acceleration due to gravity ( $g$ ). However, in the context of microbiology and biological particle dispersal, understanding of classical models alone is often insufficient to explain complex motion under real environmental conditions.

Nowadays, research has overcome the limitations of traditional theoretical calculations. It uses advanced measurement techniques such as <b>Particle Tracking Velocimetry (PTV)</b> combined with Artificial Intelligence (AI) and Computer Vision algorithms to analyze data from high-speed videos of spore release. This technique allows for accurate digital modeling of dynamic models of spore trajectories. This allows researchers to evaluate hidden aerodynamic factors, such as the effect of aerodynamic drag, which is a key factor in causing trajectories to deviate from the ideal parabola. and calculate the velocity vector and the actual initial acceleration of the spore.

With this empirical approach This allows us to create more complex and accurate mathematical models. To comprehensively explain the mechanism of microbial dispersal in the air (Aerosol Dispersal). This not only helps confirm the basic equations of physics. But it can also be applied to understanding and predicting the distribution of fungi and microorganisms in biological ecosystems. This is important information for developing microbiological models and biological contamination control measures in real environments.

---

## 2. PBL (Problem-Based Learning) challenges

These questions are designed to help students integrate their knowledge of physics. data analysis and artificial intelligence compatible with operations in the microbiology laboratory

### Challenge 1: Precision Dispersal Modeling

<b>Context:</b>
A laboratory wants to improve control over the spread of fungal spores in an incubator by using PTV-AI data to model where spores are most likely to spread in the laboratory.

<b>Challenge Questions:</b>
Students must develop mathematical models. (Mathematical Model) that can include physics factors (gravity, air resistance, air flow from the air conditioner) with particle tracking data (PTV-AI) to create a "Probability Distribution Map"** in the form of area. $X-Y$

<b>Student missions:</b>
1. Define more detailed Dynamical Equations to consider the effects of air resistance on changing air density.
2. Use time and location data obtained from PTV-AI (assuming batch data) for calibration. (Calibration) Air resistance coefficient ( $C_d$ ) appropriate to laboratory conditions.
3. Use a calibrated model to predict whether How likely are spores released from point A to spread to areas with different air concentrations? By giving weight to the actual measured speed.

<b>Expected results:</b> Creation of a digital map of the risk of fungal contamination in laboratory areas. It is based on physics dynamics that are more complex than basic equations.

### Challenge 2: Analysis of the relationship between cell size and trajectory dynamics (Cell Size and Trajectory Dynamics)

<b>Context:</b>
The size and mass of microbial particles directly affect the ratio of air resistance to inertia. which determines the actual movement path. This analysis is important in understanding why small spores exhibit different motility than larger particles.

<b>Challenge Questions:</b>
Students must analyze and critique the relationship between the physical dimensions of the spore. (Diameter $d$ ) with actual measured physics parameters (such as $v_x, v_y$ ) obtained from PTV-AI tracking.

<b>Student missions:</b>
1. Design a simulation setup by varying the particle size (e.g. $d = 2 \\mu\\text{m}, 5 \\mu\\text{m}, 10 \\mu\\text{m}$ ) while keeping the initial velocity and airflow conditions constant.
2. Compare routes Calculated trajectories (both ideal and with drag) for particles of different sizes.
3. Use mathematics to find a functional relationship ( $f(d)$ ) that describes how the ratio of air resistance to inertial force affects path deviation.
4. Present microbiological suggestions that How can this information be used to design precision airflow control systems to contain or control spore dispersal?

<b>Expected Results:</b> Creating an in-depth understanding of how nano/microscale physical properties of particles affect the diffusion dynamics of airborne microorganisms. and linking physics results to practical biological controls.',
        'summary_table' => '',
        'examples' => [
            '**Topic:** Analysis of the movement of fungal spores under air resistance (Stokes Drag).

**Situation:**
Fungal spores *Aspergillus* Diameter $5 \\, \\mu\\text{m}$ is fired at an initial speed. $v_0 = 0.2 \\, \\text{m/s}$ horizontally

**Required information:**
* Spore mass ( $m$ ): $1.5 \\times 10^{-13} \\, \\text{kg}$ 
* Air viscosity ( $\\eta$ ): $1.8 \\times 10^{-5} \\, \\text{Pa}\\cdot\\text{s}$ 
* Spore radius ( $r$ ): $2.5 \\times 10^{-6} \\, \\text{m}$ 

**Question:**
1. Calculate the drag coefficient (Drag Coefficient, $\\gamma$ ) according to Stokes\' Law.
2. Find the "Stopping Distance, $d_{stop}$ ) of the spores horizontally.

**Calculations:**

**Step 1: Calculate the $\\gamma$ value **
 $$\\gamma = 6\\pi\\eta r = 6 \\times 3.14 \\times (1.8 \\times 10^{-5}) \\times (2.5 \\times 10^{-6}) \\approx 8.48 \\times 10^{-10} \\, \\text{kg/s}$$ 

**Step 2: Calculate stopping distance ( $d_{stop}$ )**
In the world of microorganisms Air resistance causes an object to stop almost instantly in the absence of propulsion.
 $$d_{stop} = \\frac{m v_0}{\\gamma} = \\frac{1.5 \\times 10^{-13} \\times 0.2}{8.48 \\times 10^{-10}} \\approx 3.54 \\times 10^{-5} \\, \\text{m} = 35.4 \\, \\mu\\text{m}$$ 

**Analyzing results:**
If calculated according to ideal physics (there is no resistance) the spores can travel several centimeters. But in reality, the spores can only move. $35.4 \\, \\mu\\text{m}$ only before it stopped horizontally and began to fall under gravity. This is why the spread of spores requires air currents (convection) to support them.

---',
        ],
        'exercises' => [
            'โจทย์ปัญหาท้าทาย PBL เพิ่มเติมมีอยู่ในระบบ E-learning'
        ]
    ],
    [
        'title' => 'Circular motion: from centrifuges to molecular analysis',
        'description' => 'Traditional centrifuges rely on the principle of <b>Centripetal Acceleration, $a_c = \\omega^2r$ )</b> in creating centrifugal force to separate particles. It can create acceleration forces that are thousands of times stronger than gravity. This is an important basis for separating cells and particles in microbiology. However, in order to gain deeper analytical information, Research has evolved into a more complex technology, the Analytical Ultracentrifuge (AUC)**, which integrates physics principles with molecular analysis techniques.

AUC has raised the level of measurement by installing <b>Optical Detection System</b> to track changes in sample density in real time. while the sample is rotating This measurement allows us to observe the dynamics of molecular sedimentation and diffusion. (Sedimentation and Diffusion) under conditions of thermodynamic equilibrium. (Thermodynamic Equilibrium) The information gathered is the relationship between spatial concentration and time. which must also be analyzed <b>Differential equations Complex Differential Equations</b> such as the Lamm Equation. These equations describe rotational kinetics and mass exchange. To simulate and process the actual physical processes occurring within the sample.

The results of these mathematical analyzes are values. <b>Sedimentation coefficient (Sedimentation Coefficient)</b> which is a powerful physics indicator. It can be used to accurately calculate physical properties of molecules such as molecular mass, shape, and the state of binding of proteins or DNA. Integrating physics concepts (kinetics and mass transfer), mathematics (differential equations), and biology (the structure of biomolecules) in this process. It is a perfect example of how scientific principles can be used to reveal unprecedented insights into the mechanics of biomolecular systems at the microbiological level.

---

<b>Topic:</b> Calculation of relative centrifugal force (RCF) in a high-end centrifuge.

<b>Situation:</b>
The researchers wanted to separate protein complexes using analytical centrifugation (AUC) at high speed. $60,000 \\, \\text{RPM}$ 

<b>Required information:</b>
* Rotational speed ( $N$ ): $60,000 \\, \\text{RPM}$ 
* Radius from the spindle to the bottom of the tube ( $r$ ): $6.5 \\, \\text{cm} = 0.065 \\, \\text{m}$ 

<b>Question:</b>
1. Calculate the angular velocity ( $\\omega$ ) in units of $\\text{rad/s}$. 
2. Calculate the relative centrifugal force (RCF) or $g$ value. 

<b>Calculations:</b>

<b>Step 1: Convert RPM to rad/s</b>
 $$\\omega = \\frac{2\\pi N}{60} = \\frac{2 \\times 3.14 \\times 60,000}{60} \\approx 6,283 \\, \\text{rad/s}$$ 

<b>Step 2: Calculate centripetal acceleration ( $a_c$ )</b>
 $$a_c = \\omega^2 r = (6,283)^2 \\times 0.065 \\approx 2,565,950 \\, \\text{m/s}^2$$ 

<b>Step 3: Calculate RCF (compared to $g = 9.81 \\, \\text{m/s}^2$ value)</b>
 $$\\text{RCF} = \\frac{a_c}{g} = \\frac{2,565,950}{9.81} \\approx 261,564 \\times g$$ 

<b>Summary of results:</b>
At a speed of $60,000 \\, \\text{RPM}$ the machine can generate centrifugal force up to approx. $261,500$ times the Earth\'s gravity which is sufficient for the flocculation of nanoparticles.

---

## 2. PBL (Problem-Based Learning) challenges

These questions are designed to allow students to apply their knowledge of physics, mathematics, and digital data processing. To solve real problems in the microbiology laboratory Emphasis is placed on the use of AI and modeling.

### Challenge 1: Creating a mathematical model to control cell separation quality (The Sedimentation Optimization Model)

<b>Context:</b> To separate bacterial cells (such as *E. coli*) using the Centrifugation technique. We know that separation efficiency depends on rotational speed ( $\\omega$ ) and temperature ( $T$ ). Designing the most efficient analytical centrifugation (AUC) system must consider that changes in cell density are related to Lamm\'s equation under temperature conditions.

<b>Question:</b>
Create a differential mathematical model. (Differential Equation Model) that explains cell sedimentation at temperature $T$ under centripetal acceleration $a_c$ specified by including the effect of diffusion (Diffusion) into the equation. (Modified Lamm\'s equation) Then use this model to determine the value. $\\omega$ and $T$ are most suitable to separate cells of average size. $L$ to the highest purity ( $\\text{Purity} > 95\\%$ ) when the sedimentation rate constant ( $k_t$ ) and diffusion coefficient ( $D_t$ ) are known.

<b>What students must do:</b>
1. Define the variables and create a differential equation that describes the dynamics of precipitation.
2. Use physics principles to find relationships between $\\text{SCD}$ and $a_c$ 
3. Design the necessary calculation steps to find the parameters. $\\omega$ and $T$ are the most suitable.

### Challenge 2: Using AI to process AUC data to predict protein state (AI-Driven State Prediction in AUC)

<b>Context:</b> The AUC tool produces complex light intensity versus radius data. This has high dimensions (Time, Radius, Intensity). This data can be used to analyze protein binding states (Association State), but manual analysis is time-consuming.

<b>Question:</b>
Students received $N$ raw data sets from the AUC machine. This data was used to build a machine learning model using a neural network to predict the binding state of proteins (e.g. monomer, dimer, oligomer) based on the physical characteristics of the signal (e.g. slope of the graph). $\\frac{dI}{dt}$ and its relationship with $a_c$ )

<b>What students must do:</b>
1. Analyze the relationship between the physical characteristics of the signal (such as $\\frac{dI}{dt}$ ) and the values $\\text{SCD}$ and $\\text{RCF}$ . 
2. Design an AI (Feature Engineering) architecture to identify the most important physics features used to predict protein states.
3. Simulate the model training process (Training Process) and evaluate the accuracy of the model (Model Validation) by taking into account noise (Noise) caused by temperature and system fluctuations (Digital Microbiology Noise).',
        'summary_table' => '',
        'examples' => [
            'เนื้อหาเชิงคำนวณขั้นสูงจะนำเสนอในชั้นเรียน'
        ],
        'exercises' => [
            'โจทย์ปัญหาท้าทาย PBL เพิ่มเติมมีอยู่ในระบบ E-learning'
        ]
    ],
    [
        'title' => 'AI and quantitative movement analysis (Quantitative Motility Analysis)',
        'description' => 'The application of artificial intelligence (AI) and machine learning has revolutionized the field of microbial kinesis, giving rise to a new field called microbial kinesis. <b>Quantitative motion analysis (Quantitative Motility Analysis)</b> which transforms observations of the complex motility behavior of cells into numerical data that can lead to understanding the biophysical mechanisms that drive the movement of small organisms.

The process starts with managing large image data, using deep learning techniques such as U-Net architecture to perform image segmentation. (Segmentation) is accurate, which helps to effectively distinguish the position of cells from the background. Even in high noise conditions The next step is to use a multi-target tracking model. (Multi-Object Tracking) to link the positions of cells in each consecutive frame. To create complete kinematic trajectories, which are basic information for motion analysis.

from the route obtained The algorithm proceeds to extract biophysically meaningful kinematic features such as Mean Velocity, Linearity, Acceleration, and Curvature.

### Advanced analysis: Mean Squared Displacement (MSD)
In Digital Microbiology, measuring average velocity alone is not sufficient to distinguish between Brownian and ballistic movements, so we use <b>MSD</b> values to analyze behavior at the population level.

 <code></code>`python
import numpy as np

def calculate_msd(trajectory):
 # trajectory: array ของพิกัด [[x1, y1], [x2, y2], ...]
 n = len(trajectory)
 msd = np.zeros(n)
 for tau in range(1, n):
 diffs = trajectory[tau:] - trajectory[:-tau]
 sq_dist = np.sum(diffs**2, axis=1)
 msd[tau] = np.mean(sq_dist)
 return msd

# ข้อมูลตัวอย่างจากการ Tracking
positions = np.array([[0,0], [1,1], [2.1, 1.9], [3, 3.2]])
msd_values = calculate_msd(positions)
print(f"MSD values: {msd_values}")
<code></code>` 

These data are used as features to be fed into machine learning models to perform complex behavioral classifications, such as differentiating between running and tumbling movement patterns, which are important mechanisms for adapting to the environment. And more importantly, Using these unique movement patterns as biological signatures for species identification provides a profound link between computational data and modern microbiology and genetics.

---

### Step 1: Calculating linear motion (Linear Motion Analysis)

<b>1.1 Calculate distance and time taken:</b>
Distance traveled in axial direction $x$ : $\\Delta x = x_3 - x_1 = 180 \\text{ } \\mu m - 150 \\text{ } \\mu m = 30 \\text{ } \\mu m$ 
Time spent: $\\Delta t = t_3 - t_1 = 20 \\text{ } s - 10 \\text{ } s = 10 \\text{ } s$ 

<b>1.2 Calculate overall average speed:</b>
 $$v_{avg} = \\frac{\\Delta x}{\\Delta t} = \\frac{30 \\text{ } \\mu m}{10 \\text{ } s} = 3.0 \\text{ } \\mu m/s$$ 

<b>1.3 Calculate average acceleration (Average Acceleration):</b>
Average acceleration ( $\\bar{a}$ ) is the rate of change in average velocity over time:
 $$\\bar{a} = \\frac{v_{avg, final} - v_{avg, initial}}{\\Delta t}$$ 
where $v_{avg, initial} = v_{avg, 1} = 2.5 \\text{ } \\mu m/s$ and $v_{avg, final} = v_{avg, 3} = 2.4 \\text{ } \\mu m/s$ 
 $$\\bar{a} = \\frac{2.4 \\text{ } \\mu m/s - 2.5 \\text{ } \\mu m/s}{10 \\text{ } s} = \\frac{-0.1 \\text{ } \\mu m/s}{10 \\text{ } s} = -0.01 \\text{ } \\mu m/s^2$$ 
*(Note: Negative values indicate a slight decrease in overall cell velocity during the study period.)*

### Step 2: Kinetic Energy Calculation

Kinetic energy ( $KE$ ) is calculated from the formula $KE = \\frac{1}{2} mv^2$ using the overall average velocity of the cell over a given time period.

<b>Information used:</b>
Mass of cell ( $m$ ) $= 1.0 \\times 10^{-15} \\text{ kg}$ 
Average speed ( $\\bar{v}$ ) $= 3.0 \\text{ } \\mu m/s$ 

<b>2.1 Speed unit conversion:</b>
Because mass is in kilograms and we need to answer in joules, we need to convert velocity into SI units (meters per second):
 $$\\bar{v} = 3.0 \\frac{\\mu m}{s} = 3.0 \\times 10^{-6} \\text{ m/s}$$ 

<b>2.2 Calculate kinetic energy:</b>
 $$KE = \\frac{1}{2} m (\\bar{v})^2$$ 
 $$KE = \\frac{1}{2} (1.0 \\times 10^{-15} \\text{ kg}) \\times (3.0 \\times 10^{-6} \\text{ m/s})^2$$ 
 $$KE = 0.5 \\times 10^{-15} \\times (9.0 \\times 10^{-12}) \\text{ J}$$ 
 $$KE = 4.5 \\times 10^{-27} \\text{ J}$$ 

<b>Summary of results:</b>
The average acceleration rate of the cell during the study period is $-0.01 \\text{ } \\mu m/s^2$ and the estimated kinetic energy of the cell is $4.5 \\times 10^{-27} \\text{ J}$ 

---

### Challenge 1: Simulating the impact of physical variables on behavioral classification

<b>Problem name:</b> Improving the accuracy of Motility Classification under changing flow conditions.

<b>Situation:</b>
The lab wanted to use a machine learning model to classify bacterial behavior (Run vs. Tumble) based on kinematic features extracted from trajectory data. However, the students found that the model\'s accuracy decreased as the fluid flow rate ( $Flow Rate$ ) changed.

<b>Mission:</b>
1. <b>Design a virtual experiment:</b> Hypothesize how changing the fluid flow rate (e.g. from $1 \\text{ } mm/s$ to $5 \\text{ } mm/s$ ) will affect the mean path straightness ( $S$ ) and radius of curvature ( $C$ ) of cells. Based on the principles of fluid resistance (Fluid Drag) and inertia (Inertia).
2. <b>Create a model:</b> Create a physical equation. (or a simple statistical model) to describe the relationship between physical variables ( $Flow Rate$ ) and kinematic characteristics ( $S, C$ ).
3. <b>AI Suggestions:</b> Suggest ways to improve the processing steps of Deep Learning (DL) and Multi-Object Tracking (MOT) so that the Machine Learning model can compensate or deal with discrepancies caused by changes in flow conditions most efficiently.

<b>What students must deliver:</b>
* Linked equations $Flow Rate$ , $S$ , and $C$ 
* Qualitative analysis of changes How does $Flow Rate$ affect the reliability of Run/Tumble classification?
* Guidelines for improvement Pre-processing Data to reduce the impact of noise caused by fluid flow.

### Challenge 2: Integrating multidimensional data for species classification

<b>Problem name:</b> Using Motility Signature to classify microbial species with AI.

<b>Situation:</b>
The researchers wanted to use AI to classify three bacterial strains ( $Strain A, Strain B, Strain C$ ) based on their differences. Each species\' unique "movement signature" This signature is defined by a set of kinematic features extracted from the trajectory.

<b>Mission:</b>
1. <b>Creating a simulated dataset:</b> Create a simulated trajectory dataset (Synthetic Dataset) for the three bacterial species. By defining a different set of Feature values ( $S, C$ , turning frequency, maximum speed) for each species.
2. <b>Model Training:</b> Use this simulated dataset to train a Machine Learning model (such as a Support Vector Machine or Neural Network) to correctly classify species.
3. <b>Sensitivity Analysis:</b> Analyze which feature (such as $S$ vs. $C$ or $v_{avg}$ ) is most important in species classification. and explains why the movement patterns of each species create a unique signature.
4. <b>Accuracy Evaluation:</b> Evaluate the accuracy of the generated model. and discuss the limitations of using kinematic features alone to classify biological species.

<b>What students must deliver:</b>
* 3 simulated Trajectory datasets
* Model training results and feature importance analysis (Feature Importance)
* Critical discussion of the challenges in knowledge transfer from kinetic data to biological classification.',
        'summary_table' => '',
        'examples' => [
            '**Topic:** Calculation of kinetic parameters of bacteria in liquids (Kinetic Parameter Calculation in Flow)

**Laboratory context:** Students recorded the movement of bacterial cells. $E. coli$ that was grown in Pilocine phase under liquid flow using a microscope and Time-Lapse imaging system (imaging rate $t$ in seconds)

**Information received from processing:**
Suppose that by using the Multi-Object Tracking (MOT) model and extracting features (Feature Extraction) from the image data that can be processed in the frame. From $t_1$ to $t_2$ we get the coordinates $(x, y)$ of the center of the cell. And the basic kinematic characteristics can be extracted as follows:

| Time (seconds) | Coordinates $x$ (micrometers) | Coordinates $y$ (micrometers) | Average speed ( $\\mu m/s$ ) | Straightness of path (Straightness, $S$ ) | Radius of curvature (Curvature, $C$ ) |
| :----------: | :---------------------------------: | :---------------------------------: | :-----------------------: | :---------------------------------: | :--------------------------: |
| $t_1 = 10$ | $x_1 = 150$ | $y_1 = 50$ | $v_{avg, 1} = 2.5$ | $S_1 = 0.95$ | $C_1 = 0.12$ |
| $t_2 = 15$ | $x_2 = 165$ | $y_2 = 52$ | $v_{avg, 2} = 2.3$ | $S_2 = 0.90$ | $C_2 = 0.15$ |
| $t_3 = 20$ | $x_3 = 180$ | $y_3 = 54$ | $v_{avg, 3} = 2.4$ | $S_3 = 0.98$ | $C_3 = 0.08$ |

**Question:**
Calculate the acceleration rate. (Acceleration) of cell movement during $t_1$ to $t_3$ and calculate the approximate Kinetic Energy of the cell during this time. By setting the mass of the bacterial cell ( $m$ ) to be equal to $1.0 \\times 10^{-15}$ kg and using the calculated average velocity.

**How to do it:**',
        ],
        'exercises' => [
            'โจทย์ปัญหาท้าทาย PBL เพิ่มเติมมีอยู่ในระบบ E-learning'
        ]
    ],
    [
        'title' => 'Applied Physics Tri-Integration: Microbiology, Environment, and Home Economics (Applied Physics Tri-Integration)',
        'description' => 'Kinematics is the branch of physics that describes the movement of objects without considering the force that creates the movement.

### Applications in microbiology (Microbiology Application)
Spread of fungal spores occurs by shooting spores from plant structures. The sinking or floating of microbial cells in the culture solution. and the centripetal force mechanism in the centrifuge to precipitate and separate impurities.

### Applications in environmental science (Environmental Science Application)
The floating and settling of aerosols (aerosols) and volcanic ash or small pollutants in the atmosphere under the force of gravity. The falling velocity will enter the terminal velocity that is consistent with the fluid damping force law. To analyze the target areas that will be affected.

### Home Economics Application
In the working process of the washing machine Drying dynamics uses a high-speed rotating mechanism to create centripetal acceleration to separate water from the fabric fibres. and studying the flow kinetics of food ingredients with high viscosity, such as dough that undergoes swirl kneading.

## 2. 2 PBL (Problem-Based Learning) challenge questions

### Challenge 1: Analysis of sedimentation dynamics of pollutants in wastewater treatment plant sedimentation basins.
<b>Situation:</b> A wastewater treatment plant wants to separate dust and environmental sediment particles with a radius of 0.1 mm that have a higher density than water. 
<b>Mission:</b> Students will use the law of falling under acceleration to calculate the time it takes for precipitated particles to sink to the bottom of a 3.0 meter deep reservoir and propose a system to control the flow through an intelligent photoelectric sensor.

### Challenge 2: Calculating the appropriate acceleration and centrifugal force to prevent damage to finely woven cotton fabrics in water pressing.
<b>Situation:</b> A premium laundry shop encountered a problem with the drying system destroying the structure of thin cotton fabrics because the acceleration of the drum edge exceeded the limit. 
<b>Task:</b> Have students present a model for calculating the maximum acceptable rotational speed for cotton. By limiting the force applied per unit area of ​​the fiber to not more than $150 \\text{ N/g}$',
        'summary_table' => '',
        'examples' => [
            'Example 3.3 An energy-saving intelligent washing machine. The drum has a radius of 0.35 meters and rotates at a speed of 1200 revolutions per minute (rpm) during the drying period. Calculate the linear velocity at the edge of the tank and the centripetal acceleration of the water particles in the fabric.

How to do it: First, calculate the angular velocity ( $\\omega$ ) in radians per second (rad/s) from the given rotational speed.
 $$\\omega = \\frac{2\\pi N}{60} \\quad\\quad\\quad\\quad (3.19)$$ 
 Substitute the value $N = 1200 \\text{ rpm}$ to get
 $$\\omega = \\frac{1200 \\times 2\\pi}{60} = 40\\pi \\approx 125.66 \\text{ rad/s}$$ 
 Calculate the linear velocity at the edge of the tank ( $v$ ) from the relationship
 $$v = \\omega r \\quad\\quad\\quad\\quad (3.20)$$ 
 Substitute the value $r = 0.35 \\text{ m}$ to get
 $$v = 125.66 \\times 0.35 \\approx 43.98 \\text{ m/s}$$ 
 Calculate the centripetal acceleration ( $a_c$ ) of water.
 $$a_c = \\omega^2 r = (125.66)^2 \\times 0.35 \\approx 5526.47 \\text{ m/s}^2$$ 
 (equivalent to approximately 564 times the Earth\'s gravitational acceleration $g$ )
 That is, the linear velocity at the edge of the tank is 43.98 meters per second. and has a centripetal acceleration equal to $5.53 \\times 10^3 \\text{ m/s}^2$',
        ],
        'exercises' => [
            'โจทย์ปัญหาท้าทาย PBL เพิ่มเติมมีอยู่ในระบบ E-learning'
        ]
    ],
    [
        'title' => 'Exercises at the end of the chapter (revised edition)',
        'description' => 'Because you did not specify the physics content that you want to improve. I would like to propose guidelines for improving the content. It is assumed that the content deals with basic physics principles used to explain microbiological phenomena (such as thermodynamics, mass transfer, or fluid dynamics) in order to provide you with a level of academic depth and how it relates to microbiology.

If you have original content Please send it directly for improvement.

<b>however To be an example of improvement according to the principles you want. I would like to create an example of improving content in such a way as follows:</b>

***

### Example of content improvement (assumption)

<b>Updated content:</b>

Fundamental physical phenomena are the cornerstone for understanding the dynamics of biological systems. especially in the field of microbiology Movement and exchange of energy within cells They can be explained by the laws of thermodynamics and mass transfer. which is the mechanism that drives the growth and response of microorganisms. Understanding the behavior of molecules and particles related to their interactions with the environment is therefore key to deciphering the mechanisms of microbial survival and evolution.

In the context of modern microbiology The application of physics principles is critical to the analysis of biochemical processes occurring at the cellular level. For example, heat transfer plays a role in determining the rate of enzyme kinetics and the growth rate of bacteria. This is determined by the Arrhenius Equation, while molecular movement and diffusion are the main mechanisms for transporting nutrients and waste across microbial cell membranes. Membrane dynamics analysis using the principle of free energy allows us to predict changes in the structure of cell membranes with changes in solute concentration or temperature. They link mathematical models of physics with empirical data obtained from advanced microbiological techniques such as fluorescence imaging. (Fluorescence Imaging) and particle tracking analysis (Particle Tracking Analysis)

Therefore, the integration of physics and microbiology is not just about explaining separate phenomena. Rather, it creates an integrated framework that allows us to predict and design biological strategies to respond to changing environmental conditions. Understanding how energy and mass transfer are controlled at the molecular level It not only increases the accuracy of microbiological modeling; But it also opens the door to discovering new mechanisms for regulating the functioning of living things. and the development of biomaterials that use physics principles to increase the efficiency of biological processes at the bioengineering level.

***

<b>Notice on improvements:</b>

1. <b>Academic Depth:</b> Change from describing the "what" to explaining the "how" (Mechanism and Framework) using specialized terminology (e.g. thermodynamics, cell membrane dynamics, Arrhenius equation).
2. <b>Connections to Microbiology:</b> Focus on specific examples of how physics principles (e.g. Diffusion, Heat Transfer) are used to explain biological processes (e.g. bacterial growth, transport of substances).
3. <b>Eloquent and easy to read:</b> The structure is arranged logically. (from basic principles Go to application and towards integrative importance) making the content continuous and academically weighty
4. <b>Tone:</b> Use formal language. Has the tone of a university professor who emphasizes analysis and synthesis of knowledge.

---

### 2. PBL (Problem-Based Learning) challenges

#### Problem 1: Design a temperature control system to increase productivity. (Thermal-Kinetic Optimization)

<b>Situation:</b>
The Digital Microbiology Lab uses a small Bioreactor to grow two-order growth strains of *E. coli* bacteria. (Second-order kinetics) The most suitable temperature to increase the growth rate is $37.0 \\pm 0.1^\\circ\\text{C}$ 

Students receive data from temperature sensors. (Thermocouple) which indicates that the temperature control within the Bioreactor is inaccurate. The average measured value is $37.5^\\circ\\text{C}$ and has a standard deviation. $\\sigma = 0.2^\\circ\\text{C}$ 

<b>Challenge Questions:</b>
1. Use the principles of thermodynamics. (Thermodynamics) and heat transfer (Heat Transfer) to create a mathematical model to calculate the need to improve the temperature control system (PID Controller) in order to reduce the average temperature to $37.0^\\circ\\text{C}$ within $5$ minutes
2. Design a control algorithm using heat transfer equations (such as Newton\'s equations) to propose the most appropriate Controller settings (Gain, Integral, Derivative) to ensure that the calculated cell growth rate is maximized within the given temperature constraints.

<b>Emphasis on skills:</b> Application of differential physics equations. Differential Equations, Control Systems, Dynamic Modeling

#### Challenge 2: Image Processing and Contamination Prediction using AI

<b>Situation:</b>
in digital microbiology culture High-resolution microscopy and artificial intelligence (AI) are used to analyze images (Image Analysis) of cell growth in culture media (Media).

The team has collected image data. $I(x, y, t)$ of culture media and use Machine Learning models (such as Convolutional Neural Network - CNN) to classify contamination. (Contamination Type) with a training data set consisting of images of pure germs and images of contaminated germs.

<b>Challenge Questions:</b>
1. Create a mathematical model that links nutrient concentrations. (from the diffusion equation) and the physical characteristics of the image (such as color intensity or point density) used to input data to the AI model.
2. Design the architecture of CNN (Convolutional Neural Network) that is most suitable for discriminating between contamination of bacteria type A (Contaminant A) and bacteria type B (Contaminant B) by defining a loss function (Loss Function) with weight (Weighting) paying attention to the spatial difference (Spatial Difference) of the contamination points. More than the difference in color intensity (Intensity Difference)

<b>Emphasis on skills:</b> Linking spatial and temporal data. (Spatial-Temporal Data), creating mathematical models to feed AI data (Data Preprocessing), designing artificial neural networks (Neural Network Architecture), quantitative image processing. (Quantitative Image Processing)

### Exercises according to OBE (Outcome-Based Education) guidelines.

<b>Expected Learning Outcomes:</b> Students will be able to apply kinematic equations and interpret data from digital motion analysis.

1. (Remain the same) A mushroom shoots spores vertically upwards with an initial speed of 5 m/s. Calculate the maximum distance and total time. (Air resistance not considered)
2. (Remain the same) You want an RCF of 2,000 × g in a 15 cm radius centrifuge. What RPM do you need to set?
3. According to the PTV video analysis, the velocity vector of a bacterium changes from <b>v1</b> = (25<b>i</b> + 10<b>j</b>) µm/s to <b>v2</b> = (5<b>i</b> - 15<b>j</b>) µm/s over a period of 0.1 second, which the AI identifies as a "tumble" event. Calculate the <b>average acceleration vector</b> and <b>average acceleration magnitude</b> that occur during this tumble.

### Skills training according to STEAM Education guidelines

<b>Activity: Art from Motility Data</b>

* <b>Science, Technology, Math:</b> Have students use the Trajectory data of bacteria (may be the sample data provided Or create your own by simulating Random Walk in a Spreadsheet program), then use a Data Visualization tool (such as the graphing function in Excel, Google Sheets, or the Matplotlib/Seaborn library in Python) to create a visualization showing the trajectory of 10-20 bacteria in the same area.
* <b>Art:</b> Have students create a picture by specifying The "aesthetics" of the data, for example, require the color of the path to change with speed. (fast = hot color, slow = cool color), set the line thickness to change with time, or create an animation (Animation) to present the work in a format "Data Art" (Data Art)

### Exercises according to PBL (Problem-Based Learning) guidelines.

<b>Problem situation:</b> A biotechnology company is developing "Smart antibiotics" designed to interfere with the chemotaxis of pathogenic bacteria This makes it unable to move towards the host\'s tissues. Your team has been tasked with evaluating the effectiveness of this medicine. You have tools: Dark-field microscopes, high-speed cameras, Microfluidics devices. that can create nutrient gradients and PTV software for analysis

* <b>Leading question:</b>
 1. Design an experiment to compare the motility behavior of control bacteria. The experimental group (not receiving the drug) and the experimental group (receiving the drug) were subjected to conditions with and without a nutrient gradient.
 2. You will choose to use <b>What kinetic parameters</b> are available from the PTV software to measure drug effects? (e.g. average speed, turning frequency, Chemotactic Index, which measures the straightness of movement towards a food source)
 3. Sketch the graph you expect to see from this experiment (e.g., average velocity bar graph, trajectory plot of bacteria in each group) to show that the drug is actually working.

---

### Chapter References

1. <b>Young, H. D., & Freedman, R. A.</b> (2020). *University Physics with Modern Physics* (15th ed.). Pearson. (Chapter 2: Motion Along a Straight Line).
2. <b>Cole, J. L., Lary, J. W., Moody, T. P., & Laue, T. M.</b> (2008). Analytical ultracentrifugation: sedimentation velocity and equilibrium. *Methods in Cell Biology*, 84, 143-179.
3. <b>Meijering, E., Dzyubachyk, O., & Smal, I.</b> (2012). Methods for cell and particle tracking. *Methods in Enzymology*, 504, 183-200.
4. <b>Tinevez, J. Y., et al.</b> (2017). TrackMate: An open and extensible platform for single-particle tracking. *Methods*, 115, 80-90.
5. <b>Vogel, S.</b> (2005). *Living in a Physical World: The Bio-Balistics of Spore Dispersal*. (Principles of projectile motion in biology).
6. <b>Sbalzarini, I. F., & Koumoutsakos, P.</b> (2005). Feature point tracking and trajectory analysis for video imaging in cell biology. *Journal of Structural Biology*, 151(2), 182-195.',
        'summary_table' => '',
        'examples' => [
            '**Topic:** Simulation of nutrient diffusion and cell growth in a Microfluidic Bioreactor system using the Diffusion Equation.

**Question:**
In the Microfluidic Bioreactor system that has a liquid channel (Channel) width $W = 100 \\text{ µm}$ and depth $H = 50 \\text{ µm}$, nutrients (Nutrient Solution) are fed in at a constant flow rate. $Q = 50 \\text{ µL/min}$ Nutrient type $S$ has an initial concentration of $C_0 = 10 \\text{ mM}$ and the cell consumption rate is $R = k_m \\cdot C$ where $k_m = 0.5 \\text{ min}^{-1}$ (consumption coefficient)

Consider the diffusion of nutrients. $S$ according to the 2D diffusion equation, defined as $\\frac{\\partial C}{\\partial t} = D \\left( \\frac{\\partial^2 C}{\\partial x^2} + \\frac{\\partial^2 C}{\\partial y^2} \\right) - R$ where $D$ is the diffusion coefficient (Diffusion Coefficient), which takes into account the liquid flow (Convection term).

Assume that diffusion is isotropic and consider the growth of nutrients over time. $t = 10$ minutes

**Constantly set:**
* Diffusion coefficient of nutrients $D = 1 \\times 10^{-6} \\text{ m}^2/\\text{s}$ 
* Liquid flow (Convection) can be estimated from the flow rate. $Q$ and cross-sectional area $A = W \\times H$

**Question:**
Calculate the average concentration of nutrients. $C$ at the center of the Bioreactor at $t = 10$ minutes and explain the relationship between flow rate and response time of the system.

**How to do it (Solution):**

**Step 1: Calculate physical parameters**

1. **Cross-sectional area:** $A = W \\times H = (100 \\times 10^{-6} \\text{ m}) \\times (50 \\times 10^{-6} \\text{ m}) = 5.0 \\times 10^{-9} \\text{ m}^2$ 
2. **Average flow velocity ( $\\bar{v}$ ):** $\\bar{v} = \\frac{Q}{A} = \\frac{50 \\times 10^{-6} \\text{ L/min}}{5.0 \\times 10^{-9} \\text{ m}^2} = \\frac{50 \\times 10^{-6} \\text{ m}^3/\\text{min}}{5.0 \\times 10^{-9} \\text{ m}^2} = 10 \\times 10^3 \\text{ m/min} \\approx 166.67 \\text{ m/s}$ (approximate)

**Step 2: Estimating overall concentration (Simplified 1D Advection-Diffusion Model)**

Since it is a combination of convection and diffusion, we can estimate the change in concentration in the direction of flow as follows:

1. **Diffusion (Diffusion effect):** Diffusion causes the concentration to spread away from the center.
2. **Convection effect):** Flow brings nutrients into the system and carries them in the direction of the channel.

We will consider changes in the dimensions of diffusion ( $x, y$ ) and the dimensions of flow ( $z$ , which is the direction of the Flow).

**Step 3: Calculating the concentration at the center ( $\\text{t} = 10 \\text{ min}$ )**

Due to the complexity of solving the differential equation that includes the Reaction Term ( $R$ ), we will use the concept of Average Diffusion, considering that diffusion compensates for consumption within a limited time.

* **Time (t):** $10 \\text{ min} = 600 \\text{ s}$ 
* **Time Diffusion:** $\\text{Time} \\times D = 600 \\text{ s} \\times 1 \\times 10^{-6} \\text{ m}^2/\\text{s} = 6 \\times 10^{-4} \\text{ m}^2$ 

This is because the size of the Bioreactor is very small (micro level) and the flow rate is high. Changes in primary concentration are determined by nutrient input and consumption rate.

**Estimation of average concentration at the center:**
 $\\bar{C}(t) = C_0 - (\\text{Consumption Rate} \\times t) + (\\text{Input Rate} \\times t)$ 

Because $C_0 = 10 \\text{ mM}$ and $R = k_m C$ :

If considering consumption (Consumption):
 $\\Delta C_{\\text{consumed}} = \\int_0^t k_m C(t\') dt\'$ 

When estimating $C(t)$ using the average between $C_0$ and $C_f$ (Final Concentration) and consider the flow effect:
 $\\bar{C}(10 \\text{ min}) \\approx 10 \\text{ mM} - (k_m \\cdot C_0 \\cdot t) + (\\text{Net Input})$ 

From preliminary calculations considering a constant consumption rate:
 $C_{\\text{consumed}} = k_m \\cdot C_0 \\cdot t = 0.5 \\text{ min}^{-1} \\times 10 \\text{ mM} \\times 10 \\text{ min} = 5 \\text{ mM}$ 

**Results:**
 $\\bar{C}(10 \\text{ min}) \\approx 10 \\text{ mM} - 5 \\text{ mM} = 5 \\text{ mM}$

**Description of relationship:**
The nutrient concentration decreased significantly (from $10 \\text{ mM}$ to $5 \\text{ mM}$ ) over a period of 10 minutes due to consumption by the cells at a constant rate. Although diffusion serves to distribute nutrients evenly, fast convection means that changes in concentration are driven by the primary consumption rate rather than diffusion over this limited period of time.

---',
        ],
        'exercises' => [
            'โจทย์ปัญหาท้าทาย PBL เพิ่มเติมมีอยู่ในระบบ E-learning'
        ]
    ],
];
