# Chapter 6: Balance, Torque, and the Architecture of Living Things (Equilibrium, Torque, and the Architecture of Life)

 ![ภาพประกอบบทที่ 6](./images/ch06.png) 
*Figure 6.1: 3D rendering of ATP Synthase, a molecular power plant in cells that works by rotational equilibrium. The flow of protons creates driving torque (orange), causing the rotor (blue) to rotate relative to the stator (green). This rotation is balanced by the torque resistance from ATP synthesis (purple), resulting in continuous energy production at a constant speed*.

## Chapter teaching management plan
### Content topic
1. Conditions of Balance: Two laws that govern the universe. (Balance per shift and balance per rotation)
2. Torque: Power of twisting (Torque = r x F)
3. Applications in Modern Microbiology: Cryo-EM Imaging the Architecture of Equilibrium
4. ATP Synthase: The kinetic balance that drives life.
5. Biosensors and IoT: A disturbed balance is a signal
6. Artificial intelligence (AI) and molecular dynamics (MD) simulations

### Behavioral objectives
When you have finished studying this chapter Students can:
1. Explain and analyze static and kinetic equilibrium in the context of cell structure and machinery.
2. Correctly calculate the torque that occurs in molecular motors such as ATP Synthase and flagellum.
3. Explain the Cryo-EM process for imaging protein structures using digital technology.
4. Explain the working principles of cantilever biosensors and data connection through the IoT system.
5. Explain the concept of using AI and molecular dynamics (MD) simulations to test protein stability.

### Teaching methods and learning activities
1. Interactive lecture on balance and torque at the nanometer level.
2. Watching a video showing the operation of the ATP Synthase motor and the Cryo-EM process.
3. Group activity: Design a bacterial contamination notification system with IoT sensors.
4. STEAM activity: Creating and simulating the motion of molecular machines with physics software.

### Teaching media
1. Teaching documents, Chapter 6
2. Media presentation on protein structure from the PDB (Protein Data Bank) database.
3. Physics simulation software (Algodoo/Python) or Interactive Molecular Viewers application
4. Molecular Motors Animated Video

### Measurement and evaluation
1. Solving problems regarding force balance and torque in biomechanical systems.
2. Evaluation of molecular machine simulation work and presentation of physics parameters.
3. PBL case study analysis on Z-ring door lock antibiotic design.

---

## 6.1 Introduction: Architecture of stillness and dynamism.

In the world of microbiology and biophysics The architecture of living things is not limited to the biochemical dimension. But it is also an inevitable result of the principles of physics. From the large-scale structure of cells (e.g., the cytoskeleton) to the mechanics of nanoscale protein machinery. These structures exist and function stably under the principle of **Equilibrium**, a state in which all forces and moments completely cancel each other out. Understanding the relationship between balance and torque is key to deciphering how biological structures are stabilized. And how do complex molecular movement mechanisms occur? We will explore that equilibrium is not limited to static equilibrium, but also includes kinetic equilibrium, which describes motion and rotation at a constant speed. It is the basis for the functioning of motor proteins and enzymes in metabolism.

Connecting these principles of physics with microbiology in the digital age is extremely important. This is especially true when we use mathematical tools and vectors to analyze complex biological systems. We can use these principles as a foundation for developing cutting-edge biophysical techniques, such as using molecular dynamics (MD) simulations to predict protein stability. and simulate the movement of atoms in various conditions, which allows us to deeply understand the mechanism of protein folding and biochemical reactions. In addition, the principle of equilibrium is the basis for processing quantitative data in microbiological technology, such as creating three-dimensional models of protein structures using techniques. **Cryo-Electron Microscopy (Cryo-EM)** and the application of this principle in the system **Biosensors** and **Lab-on-a-chip** systems connected to IoT networks for real-time biological data tracking.

Therefore, physics is not just an abstract theory. But it is a computational framework that is indispensable to deciphering the secrets of life in the bioinformatics age. (Bioinformatics) Advances in the field of microbiology require a profound combination of advanced physics principles and digital technology. To reveal the biological architecture and working mechanisms of the molecular machinery at the most detailed level.

### AI analysis add-on
As a professor of physics and mathematics with expertise in Digital Microbiology, I have created some computational examples and challenges that directly connect physics principles to digital microbiology technology:

---

## 1. Detailed calculation example (Solved Advanced Example)

**Topic:** Analysis of equilibrium and torque of protein motors in microfluidic systems (application of physics principles to Lab-on-a-chip)

**Situation:**
We are studying the function of molecular motor proteins that are used to move substances within microscopic channels. (Microchannel) which simulates the architecture of the system Lab-on-a-chip To measure the flow rate of solutions in the microbiology laboratory.

Suppose this motor protein has arms that create torque to propel the particle. (representing a substance) along a channel, with force and torque equations describing axial motion $x$ and $y$ as follows:

* **Driving Force:** $F = \frac{k}{2} \omega^2 r$ (depends on angular velocity $\omega$ and $r$ radius of interaction)
* **Resistive Force:** $F_{resist} = -\mu v$ (depends on viscosity $\mu$ and linear velocity $v$ )
* **Equilibrium Condition:** The system is in equilibrium when $T = 0$ where $T = F - F_{resist}$ 

**Question:**
Given that:
1. Viscosity of solution ( $\mu$ ) = $0.01 \, \text{Pa} \cdot \text{s}$ 
2. Required flow rate ( $v$ ) = $10^{-4} \, \text{m}/\text{s}$ 
3. Motor constant ( $k$ ) = $5 \times 10^{-5} \, \text{N}/\text{m}^2$ 
4. Angular velocity ( $\omega$ ) = $0.5 \, \text{rad}/\text{s}$ 
5. Interaction radius ( $r$ ) = $10 \, \text{nm} = 10^{-8} \, \text{m}$ 

Calculate whether the system will be in equilibrium or not. And if it's not balanced What is the net torque produced?

**How to do it (Solution):**

**Step 1: Calculate the driving force ( $F$ )**
 $$F = \frac{k}{2} \omega^2 r$$ 
 $$F = \frac{5 \times 10^{-5} \, \text{N}/\text{m}^2}{2} \times (0.5 \, \text{rad}/\text{s})^2 \times (10^{-8} \, \text{m})$$ 
 $$F = (2.5 \times 10^{-5}) \times (0.25) \times (10^{-8})$$ 
 $$F = 6.25 \times 10^{-15} \, \text{N}$$ 

**Step 2: Calculate the resistance force ( $F_{resist}$ )**
 $$F_{resist} = \mu v$$ 
 $$F_{resist} = (0.01 \, \text{Pa} \cdot \text{s}) \times (10^{-4} \, \text{m}/\text{s})$$ 
 $$F_{resist} = 1 \times 10^{-6} \, \text{N}$$ 

**Step 3: Calculate net torque ( $T$ )**
Net torque is the difference between the forces at angles and directions (assuming that the forces $F$ and $F_{resist}$ make angles $90^\circ$ to each other in this system. to create resistance)
 $$T = F - F_{resist}$$ 
 $$T = (6.25 \times 10^{-15} \, \text{N}) - (1 \times 10^{-6} \, \text{N})$$ 
 $$T \approx -1.00000625 \times 10^{-6} \, \text{N}$$ 

**Summary of results:**
Because $|F_{resist}| \gg |F|$ (the resistance force is much larger than the driving force), the system **does not enter equilibrium (Not in Equilibrium)** in this condition, but there is a net torque that occurs, which is approximately $-1.00000625 \times 10^{-6} \, \text{N}$, which indicates that viscous resistance dominates the motor protein's propulsion mechanism in a given motion.

**Biological interpretation:**
This calculation shows that Although there is a physical propulsion mechanism (Torque) of protein motors, But the resistance force of the fluid environment (Viscous Resistance) in Microfluidic systems is much larger. This means that the movement of molecules is controlled primarily by the kinetic balance caused by fluid resistance. It is not the driving force of motor proteins.

---

## 2. 2 PBL (Problem-Based Learning) challenge questions

These problems are designed to require students to integrate knowledge of physics, mathematics, and digital technology (AI, MD, IoT) to solve problems encountered in a microbiology laboratory.

### Challenge 1: Predicting protein stability using AI and Molecular Dynamics (MD).

**Context:** In new drug research The researchers wanted to understand how small changes to the amino acid sequence of a target protein would affect that protein's stability and structure. To design drugs that can bind to proteins precisely

**Question:**
Students must use the principles of **Molecular dynamics simulation (Molecular Dynamics, MD)** and **Artificial intelligence (AI)** to predict the thermal stability of protein A with mutation (Mutation) with the following steps:

1. **Modeling:** Use MD software to simulate the atomic movements of protein A and protein A with mutations. in the specified culture temperature condition ( $37^\circ\text{C}$ ) for $10\text{ns}$ 
2. **Energy Analysis:** Calculate the free energy of the system (Free Energy) and measure the structure's oscillation (RMSD - Root Mean Square Deviation) to evaluate the stability of the structure.
3. **AI processing:** Use a machine learning model (such as CNN or RNN) to input the stability and energy property vectors obtained from the MD results, so that the AI can predict the overall stability of the mutant protein A.
4. **Interpretation of results:** Compare the AI predicted results with the MD simulation results and conclude which mutations result in the greatest energy imbalance.

**Questions for discussion:**
* How do you design a dataset so that AI can effectively learn the relationship between molecular dynamics and protein stability?
* How do mathematical errors (such as $k_B T$ estimation or force calculations) in the MD stage affect AI predictions?

### Challenge 2: Controlling system balance Lab-on-a-chip with IoT and Biosensors

**Context:** To measure the concentration of neurotransmitters. (Neurotransmitter concentration) in blood samples or microbiological specimens The researchers used a Biosensor system connected to an IoT (Internet of Things) network and a Lab-on-a-chip system. To control the culture conditions to be constant.

**Question:**
Students are required to design and analyze temperature and flow rate control systems that use the principles of equilibrium and fluid physics. This is to ensure that the measurement is as accurate as possible.

1. **Control System Design:** Design a mathematical equation that describes the relationship between flow rate ( $Q$ ), culture temperature ( $T$ ), and substance concentration (C) in the microchannel system using the principles of thermodynamic balance and fluid kinetics.
2. **Application of IoT and Biosensors:** Assuming an IoT sensor detects endpoint temperature ( $T_{measured}$ ) and concentration data ( $C_{measured}$ ), students need to develop a PID (Proportional-Integral-Derivative) control algorithm to calculate and adjust flow ( $Q$ ) and control temperature ( $T_{setpoint}$ ) in real time. To keep the system in a state of equilibrium as desired
3. **Fault analysis:** If the control system has a fault (such as the temperature at the destination deviates $2^\circ\text{C}$ ) Calculate how this change affects the flow rate (Flow Rate) and the accuracy of the measurement (Error).

**Questions for discussion:**
* Linking balance principles (Thermodynamic Equilibrium) with PID control in IoT systems. What are the mathematical challenges?
* How can we use our understanding of torque and fluid dynamics to help improve the physical design of Lab-on-a-chip To be more efficient?

## 6.2 Conditions of Equilibrium: Two laws that govern the universe.

As a Thai language expert and university teacher I would like to improve this content by adding an academic dimension and connection with the science of biology. To gain depth that can be applied in concrete microbiology research.

---

For a rigid body to exist in a state of mechanical equilibrium (Mechanical Equilibrium), it must meet the conditions of equilibrium in both the linear and rotational dimensions simultaneously. This confirms that the object has no relative acceleration in both the axial and horizontal directions. Understanding this principle lays an important foundation for analyzing the dynamics of biological systems. This is especially true in the context of microbiology where the movement and arrangement of cells and the structure of biofilms must be considered.

The first condition is **Balance towards promotion (Translational Equilibrium)** which requires that the sum of the net external forces acting on an object be zero ( $\Sigma\mathbf{F}_{\text{ext}} = 0$ ). As a result, the object will not experience linear acceleration ( $\mathbf{a} = 0$ ) and can remain fixed in position or move at a constant speed. (including stagnation) in microbiology This principle is important in understanding how chemical or physical forces acting on cells (such as osmotic forces or cell interaction forces) affect the movement and spread of microorganisms.

The second condition is **Rotational Equilibrium** which is defined as the sum of all external torque around any reference point. must be zero ( $\Sigma\mathbf{\tau}_{\text{ext}} = 0$ ). This condition guarantees that the object will have no angular acceleration ( $\mathbf{\alpha} = 0$ ) and can rotate with constant angular velocity. Analysis of this rotational balance is especially important in studying the dynamics of cellular nanoscale structures (such as the rotation of molecules within cell membranes) and in determining the direction of growth and organization of living organisms in large-scale systems, such as in the study of biofilm formation, a system that relies on the balance of forces and moments to organize living organisms into mechanically stable structures.

### AI analysis add-on
As a professor of physics and mathematics specializing in Digital Microbiology, I present content and challenges that link the principles of equilibrium mechanics with the analysis of digital microbiological systems.

---

## 1. Detailed calculation example (Solved Advanced Example)

**Situation:** Analysis of bacterial cell balance (Rigid Body Equilibrium) in the culture medium flow system. (Microfluidic Flow System)

**Problem:** A bacterial cell (Rigid Body) with an approximate size of 2.0 $\mu m$ and a mass of 100 $nm^3$ is suspended in a Microfluidic Channel system with a fluid flow of velocity. $v = 5 \text{ mm/s}$ in the $x$ direction and $y$ direction, there is an external flow resistance force acting on the cell in the direction $F_x = -1.5 \text{ nN}$ and $F_y = -0.8 \text{ nN}$ Calculate the linear acceleration and torque acting on the cell. and check the balance

**How to do it:**

**1. Balance towards promotion (Translational Equilibrium)**

According to conditions $\sum \mathbf{F}_{\text{ext}} = 0$ 

* **Set force:**
 $F_x = -1.5 \text{ nN}$ (force resisting flow in the direction $x$ )
 $F_y = -0.8 \text{ nN}$ (force resisting flow in the $y$ )
 Assume that there are no external forces in the direction $z$ ( $F_z = 0$ )

* **Calculate linear acceleration:**
 $\sum F_x = F_x = -1.5 \text{ nN}$ 
 $\sum F_y = F_y = -0.8 \text{ nN}$ 
 $\sum F_z = F_z = 0$

* **Analysis of results:**
 Since $\sum F_x \neq 0$ and $\sum F_y \neq 0$ show that the sum of the external forces acting on the cell is not zero.
 linear acceleration in the direction $x$ and $y$ are therefore nonzero ( $\mathbf{a} \neq 0$ ).
 $$\mathbf{a} = \frac{\sum \mathbf{F}_{\text{ext}}}{m}$$ 
 $$\mathbf{a}_x = \frac{-1.5 \times 10^{-9} \text{ N}}{100 \times 10^{-21} \text{ kg}} = -1.5 \times 10^{10} \text{ m/s}^2$$ 
 $$\mathbf{a}_y = \frac{-0.8 \times 10^{-9} \text{ N}}{100 \times 10^{-21} \text{ kg}} = -0.8 \times 10^{10} \text{ m/s}^2$$ 

* **Conclusion:** Bacterial cells are not in a state of mechanical equilibrium. (Translational Equilibrium) because there is a net external force acting on it. cause acceleration

**2. Rotational Equilibrium**

Since the problem does not specify an external torque ( $\sum \mathbf{\tau}_{\text{ext}}$ ), we will assume that there is no external torque (i.e., no torque) acting on the cells in this system.
 $$\sum \tau_{\text{ext}} = 0$$ 
Therefore, the angular acceleration ( $\alpha$ ) will be zero ( $\alpha = 0$ ) and the cell will not rotate.

**Conclusion of the example:** Even though the cell is rotationally balanced, (There is no rotation) but the cell is not in equilibrium per shift. Because there is an external flow resistance force acting on it. causing cells to move with acceleration

---

## 2. PBL (Problem-Based Learning) challenges

These problems are designed to allow students to integrate physics equilibrium principles with quantitative data analysis from the microbiology lab. and data processing with artificial intelligence (AI)

### Challenge 1: Evaluating Balance and Flow Control in Microfluidic Systems (Translational Focus)

**Context:** The student is a biology engineer working with Microfluidic systems to control the spread and growth of microbial cells (Microbe Culture).

**Problem situation:**
Microfluidic systems are used to grow endospore cells in media with a specific viscosity (Viscosity). The culture temperature is $42^\circ C$ and has control over the flow rate of the liquid. $Q = 10 \mu L/min$ 

The students used a Flow Sensor and a Cell Density Sensor to check whether the cells were in mechanical equilibrium while flowing through the channel.

**Mission:**
1. **Create a mathematical model:** Create an equation that relates the flow rate ( $Q$ ) to the flow resistance force ( $\Sigma \mathbf{F}_{\text{flow}}$ ) acting on a sized cell. $1.5 \mu m$ which is a rigid body (Rigid Body) while flowing through the channel.
2. **Data Analysis:** If the data from the sensor shows that the cell speed ( $v$ ) has changed from the value calculated according to the Translation Equilibrium to $10\%$, analyze which factor? (Viscosity of the culture medium, temperature, or set flow rate) has the greatest impact on deviations from equilibrium. and propose ways to improve the system to maintain balance

**What students must deliver:**
* Mathematical equation that describes flow resistance according to the principle of balance.
* Analysis of physical deviations that occur with the system
* Engineering suggestions for improving Microfluidic systems

***

### Challenge 2: Investigating angular balance and cell behavior in a rotating system (Rotational Focus)

**Context:** Students use the spinning culture technique to evaluate distribution and arrangement. (Orientation) of bacterial cells in the culture medium

**Problem situation:**
In rotating culture of microbial cells in a rotary culture vessel (Rotary Culture Vessel), which is a system that must maintain cells in a state of mechanical equilibrium (Rotational Equilibrium) to ensure that cell distribution is in accordance with the initial settings. and no distortion due to centrifugal force

**Mission:**
1. **Analyse torque:** Explain that the centrifugal force acting on the cell (Rigid Body) during rotation is How does it create external torque ( $\Sigma \mathbf{\tau}_{\text{ext}}$ )?
2. **Application of AI:** If you use a digital camera and AI algorithm to analyze a photograph of the arrangement of cells ( $X, Y$ coordinates) and find that the geometric deviation of the cell is higher than the value calculated from the rotational equlibrium, explain the relationship between the measured angular deviation ( $\Delta \theta$ ) and the physics error occurring in the system.
3. **Improvement:** Propose a method for adjusting the rotational speed control ( $RPM$ ) so that the system returns to the desired state of mechanical equilibrium. Based on balance calculations

**What students must deliver:**
* Physical explanation of the relationship between centrifugal force and torque.
* Creating an error model (Error Model) between measured values and theoretically expected values.
* A practical approach to using AI data to optimize the mechanics parameters of a rotating system.

## 6.3 Torque: The power of twisting.

Torque ( $\tau$ ) is a physics quantity used to describe the ability of a force to produce rotational effect in a mechanical system. This is an important fundamental concept in understanding the dynamics of motion and energy transfer at the microscopic level. According to mathematical principles Torque is determined by the cross product of the position vector from the point of rotation to the point of action of the force ( $\mathbf{r}$ ) with the force vector ( $\mathbf{F}$ ): $\tau = \mathbf{r} \times \mathbf{F}$ , which represents the measure of the effect of the action of the force away from the center of rotation. Calculation of torque is therefore given by $\tau = rF\sin(\theta)$ where $\theta$ is the angle between the vectors. $\mathbf{r}$ and $\mathbf{F}$ which indicate the force component that is perpendicular to the actual motion.

In the context of modern microbiology Torque is not just a mechanical concept. It is the key mechanism that drives the operation of all molecular machines and rotary biological systems. These systems rely on the conversion of chemical energy into mechanical energy through precise rotation. An important example is The function of the flagellum (Flagella) and the torque used to drive its movement. which is important energy for the movement and spread of living things Torque therefore serves as a measure of the efficiency of force transfer at the molecular level.

Therefore, studying torque in biological systems is a key aspect of mechanical microbiology research. Mechanobiology and cellular biophysics have helped researchers understand the physical mechanisms behind energy synthesis (e.g. ATP synthase) and genetic material synthesis (DNA gyrase). Understanding this relationship between force and rotational moment It allows us to design and understand the complex mechanisms of action of these biological machines. which is the foundation for further development of advanced biotechnology.

### AI analysis add-on
As a professor of physics and mathematics specializing in Digital Microbiology, I present problems and calculations that connect physics principles (torques) with real data in the microbiology and digital technology lab.

---

## 1. Detailed calculation example (Solved Advanced Example)

**Topic:** Torque analysis in the movement of the bacterial flagellum (Flagellar Motor Torque Analysis)

**Situation:**
Researchers are studying the mechanical performance of a bacterial flagellum motor used to move through liquids (Flow) to assess the relationship between force exerted and the ability to rotate (torque).

**Required information:**
1. **Location where the force acts ( $r$ ):** Distance from the Pivot Point to the point where the force acts. (flagellum area) is $r = 150$ nanometers (nm)
2. **Force vector ( $F$ ):** The force resulting from the propulsion of the flagellum motor is $F = 50$ Nano Newton ( $\text{nN}$ )
3. **Angle between vectors ( $\theta$ ):** The driving force makes an angle. $\theta = 60^\circ$ with position vector (Perpendicular to the axis of rotation)

**Question:**
Calculate the magnitude of torque ( $\tau$ ) that the flagellum motor can produce. and explain the biological meaning of this result.

**Calculations:**
Use the torque size formula:
 $$\tau = r F \sin(\theta)$$ 

**Substitute value:**
 $$\tau = (150 \text{ nm}) \times (50 \text{ nN}) \times \sin(60^\circ)$$ 

**Step 1: Calculate the $\sin(60^\circ)$ value **
 $$\sin(60^\circ) \approx 0.866$$ 

**Step 2: Calculate Torque**
 $$\tau = 150 \times 50 \times 0.866$$ 
 $$\tau = 7500 \times 0.866$$ 
 $$\tau = 6495 \text{ nN}\cdot\text{nm}$$ 

**Results:**
The torque that a flagellum motor can produce is ** $6,495 \text{ nN}\cdot\text{nm}$ **

**Biological interpretation:**
This calculated torque represents the mechanical ability of the motor to produce rotation per given unit of distance. (In this context, the ability to drive bacterial movement.) Higher torque values ​​indicate that the motor is more efficient at converting chemical energy (ATP) into kinetic energy under given force and angle conditions. Researchers can use this value to compare the performance of different bacterial strains. or designing biological machines (Bio-machines) that have higher efficiency in movement.

---

## 2. PBL (Problem-Based Learning) challenges

These challenges are designed to help students apply their knowledge of physics to microbiological data processing and artificial intelligence (AI).

### Challenge 1: Finding the most suitable flow parameters (Flow Optimization via Torque)

**Context:**
The laboratory is conducting experiments to determine the optimal flow rate (Flow Rate, $v$ ) for transporting nutrients to bacterial cells. To achieve maximum efficiency in the rotation of the flagellum motor. The data obtained are cell size ( $D=2.0 \mu\text{m}$ ), fluid viscosity ( $\mu$ ), and measured torque ( $\tau$ ).

**Question:**
Let the physical values of the system be as follows:
* Size of bacterial cell ( $D$ ) = $2.0 \mu\text{m}$ 
* Liquid viscosity ( $\mu$ ) = $1.5 \times 10^{-3} \text{ Pa}\cdot\text{s}$ 
* Torque required for minimum movement ( $\tau_{\text{min}}$ ) = $10 \text{ nN}\cdot\text{nm}$ 

Calculate the angular flow rate ($\omega$ ) required for the motor to produce the specified torque. Assuming that the relationship between torque and flow rate satisfies the mechanical equations related to viscosity (given $F = \mu \cdot v \cdot A$ and $r = D/2$ ).

**Questions for learning:**
1. Create equations for the physical relationships that connect them. $\tau$ with angular flow rate ( $\omega$ ) and fluid properties
2. Use the generated equation to calculate the minimum angular flow rate ( $\omega$ ) required to propel the bacterial cell into motion under the specified conditions.
3. If AI systems are used to analyze thousands of experimental data Students will use this torque calculation to teach an AI model to predict how changes in flow rate will affect changes in motor efficiency?

### Challenge 2: Processing AI data to improve culture conditions (AI-Driven Culture Optimization)

**Context:**
The researchers used a system of sensors and AI to monitor culture conditions (temperature $T$ , flow rate $v$ , and cell density measurements). $\rho$ ) to predict the growth rate of bacteria. which is linked to the propulsion mechanism of the flagellum

**Question:**
Suppose that the AI system has analyzed the experimental data and found that the efficiency of the propulsion system (measured in torque per unit of energy) is inversely related to culture temperature ( $T$ ) and cell density ( $\rho$ ).

**Questions for learning:**
1. Create a mathematical equational model that simulates the relationship between the measured torque ( $\tau$ ) and the culture variables ( $T$ and $\rho$ ) using thermal theory and fluid mechanics. (Assume that the loss of heat energy depends on $\rho$ and $T$ )
2. If AI predicts that the optimum temperature to increase torque in motion is $T_{\text{opt}} = 37^\circ\text{C}$ and the optimum cell density is $\rho_{\text{opt}} = 10^9 \text{ cells}/\text{mL}$ Use this model to determine the temperature range and cell density range that the AI ​​should recommend for controlling the culture. To get the highest torque value
3. Discuss the importance of applying physics principles (torque) to verify the reliability of AI-generated data (Data Validation) in the context of Digital Microbiology (biological data processing).

## 6.4 Applications in modern microbiology

Because you did not specify the content of the original physics lecture. I would like to propose an update of the content based on basic physics principles related to biological systems and diffusion (Transport Phenomena), which are extremely important topics in connection with microbiology research.

***

**Content improvements (Example):**

At the basic level of physics The movement and mass transfer of particles in open and closed systems is governed by the principles of thermodynamics and statistical mechanics. (Thermodynamics and Statistical Mechanics), which indicates that diffusion (Diffusion) is not just random movement. Rather, it is a process determined by differences in potential energy gradients and the thermodynamics of the system. Understanding the behavior of the molecules and the energy that drives these transports is therefore a cornerstone to understanding the dynamics of biological processes.

When applying this principle of physics to microbiology We will see that the diffusion of nutrients and waste products through the cell membrane of bacteria. Or the movement of protons across cell membranes (Proton Motive Force) are all subject to the dynamic limitations of physics. In the context of microbiology The movement of substances is not a process that occurs independently. But it is determined by the system's unbalanced condition. (Non-equilibrium systems) and energy transfer (Energy Transfer), which are factors that determine the rate and direction of biochemical reactions.

Modern microbiology research has moved beyond consideration of linear diffusion to the study of more complex phenomena such as stochastic diffusion and the effects of thermodynamics on cell growth. Computational physics analysis Computational physics and statistical mechanics are therefore used to model the dynamics of interactions between living things and their environment, such as simulating the transport of proteins across cell membranes. or predicting the growth rate of bacterial populations under different conditions. This allows us to gain a deeper understanding of the physical mechanisms that drive evolution and metabolic processes at the molecular level.

### AI analysis add-on
Because you did not provide specific content in the question. But in my role as Professor of Physics, Mathematics, and Digital Microbiology, I will create example problems and challenges that connect physics and mathematics principles with applications in the microbiology laboratory. (Bioreactor/Microfluidics) based on the principles of control and data processing systems.

---

## 1. Detailed calculation example (Solved Advanced Example)

**Topic:** Analysis of mass transfer rate and fluid dynamics in a small bioreactor system.

**Situation:**
Students experimented with culturing bacteria in a small bioreactor system with controlled flow rate (Flow Rate) and temperature (Temperature). This system was designed as a laminar flow system to create an even distribution of nutrients.

**Required information:**
* **Average cell size of microorganisms (D):** $2.0 \mu m$ 
* **Nutrient flow rate (Flow Rate, Q):** $5.0 \text{ mL/min}$ 
* **Viscosity of nutrients (Viscosity, $\mu$ ):** 1.5 mPa $\cdot$ s
* **Culture temperature (T):** $37.0^\circ\text{C}$ 
* **Assumptions:** The flow is Laminar Flow and heat transfer follows the simple equation of heat conduction (Fourier's Law of Heat Conduction).

**Question:**
Calculate the average nutrient flow velocity ( $v$ ) and the total heat transfer rate per unit time ( $\dot{Q}_{heat}$ ) that occur when the system operates at these conditions.

**Calculations:**

**Part 1: Calculating average flow velocity ( $v$ )**

1. **Calculate flow volume per unit time ( $Q'$ ):**
 $$Q' = \frac{5.0 \text{ mL}}{60 \text{ s}} = 0.0833 \text{ mL/s}$$ 

2. **Convert volume units to surface area. (Assume that the cross-sectional area of ​​the flow pipe $A$ has value $1.0 \text{ cm}^2$ ):**
 $$Q' = A \cdot v$$ 
 $$v = \frac{Q'}{A}$$ 
 $$v = \frac{0.0833 \text{ cm}^3/\text{s}}{1.0 \text{ cm}^2} = 0.0833 \text{ cm/s}$$ 

3. **Convert speed to appropriate units:**
 $$v = 0.0833 \frac{\text{cm}}{\text{s}} \times \frac{3600 \text{ s}}{100 \text{ cm/m}} \approx 3.0 \text{ m/s}$$ 

**Part 2: Calculation of total heat transfer rate ( $\dot{Q}_{heat}$ )**

Because it is an advanced level calculation. We will use the principle of heat transfer rate (Heat Transfer Rate) related to mass flow rate (Mass Flow Rate), assuming that heat is transferred across the fluid surface.

1. **Calculate the mass flow rate of nutrients ( $\dot{m}$ ):**
 * Nutrient density ( $\rho$ ): Assume $\rho = 1000 \text{ kg/m}^3$ (for water/solution).
 $$\dot{m} = \rho \cdot Q'$$ 
 $$\dot{m} = 1000 \frac{\text{kg}}{\text{m}^3} \times 0.0833 \times 10^{-6} \text{ m}^3/\text{s} \approx 8.33 \times 10^{-5} \text{ kg/s}$$ 

2. **Calculate the heat transfer rate ( $\dot{Q}_{heat}$ ) using the heat conduction assumption (for Bioreactor systems):**
 $$\dot{Q}_{heat} = \dot{m} \cdot C_p \cdot \Delta T$$ 
 * $C_p$ (specific heat capacity of nutrients): Assume $C_p = 4.18 \text{ kJ/kg}\cdot^\circ\text{C}$ 
 * $\Delta T$ (temperature difference): $\Delta T = T_{out} - T_{in}$ . Suppose the temperature of the nutrient decreases. $0.1^\circ\text{C}$ during flow

 $$\dot{Q}_{heat} = (8.33 \times 10^{-5} \text{ kg/s}) \times (4180 \text{ J/kg}\cdot^\circ\text{C}) \times (0.1^\circ\text{C})$$ 
 $$\dot{Q}_{heat} \approx 0.034 \text{ J/s} \quad \text{หรือ} \quad 0.034 \text{ W}$$

**Summary of results:**
This system has a flow of nutrients with a velocity of approx. $3.0 \text{ m/s}$ and the total heat transfer per unit time is approximately $0.034 \text{ วัตต์}$, which is important information for designing the temperature control system of the Bioreactor.

---

## 2. PBL (Problem-Based Learning) challenges

### Challenge 1: Finding thermodynamic equilibrium and cell dynamics (Thermodynamic and Kinetic Equilibrium)

**Situation:**
Students receive data from a Digital Microbiology Bioreactor system that controls the temperature and fluid flow rate to increase the enzyme yield in the culture medium (Media). The goal is to find out "Optimal Operating Point" (Optimal Operating Point) that gives the highest productivity. It takes into account both cell growth and the physical limitations of the system.

**Question:**
The cell growth equation (Monod kinetics) is given as follows:
 $$\mu = \mu_{\text{max}} \left( \frac{S}{K_s + S} \right) \cdot f(T)$$ 
where $\mu$ is the specific growth rate, $S$ is the nutrient concentration, $K_s$ is the Michaelis constant, and $f(T)$ is a temperature function representing the effect of temperature.

**Data used in the analysis:**
* $\mu_{\text{max}} = 0.5 \text{ hr}^{-1}$ 
* $K_s = 1.0 \text{ g/L}$ 
* Temperature function $f(T) = \exp\left(-\frac{E_a}{R T}\right)$ by $E_a = 50,000 \text{ J/mol}$ and $R = 8.314 \text{ J/mol}\cdot\text{K}$ 
* Assume that the maximum growth rate ( $\mu_{\text{max}}$ ) will occur at $T_{\text{opt}} = 38.5^\circ\text{C}$ 
* **Challenge:** Use principles of physics and mathematics to create a model that demonstrates:
 1. How does the optimal temperature ( $\mu_{\text{max}}$ ) affect the growth rate ( $\mu$ )?
 2. If the flow rate ( $Q$ ) is adjusted, how does it affect the heat distribution in the Bioreactor? And what parameters (temperature or flow rate) should students control to ensure that $\Delta T$ within the system has the lowest value. (to reduce energy loss)

**Questions for students:**
Propose a method for controlling the Bioreactor system to maximize enzyme production. It specifies the mathematical conditions required to consider the relationship between cell dynamics (Kinetics) and fluid dynamics (Fluid Dynamics/Thermodynamics).

---

### Challenge 2: AI Data Processing and Feedback Control

**Situation:**
The lab uses high-speed sensors and microscopes connected to artificial intelligence (AI) to analyze cell morphology and particle flow in real time to predict bacterial growth rates.

**Question:**
Students are required to design and analyze a data set to improve a Bioreactor's control system so that it can respond quickly to changes in the environment.

**Data used in the analysis:**
* Input data from AI: $\text{Input} = \{ \text{Image Feature} (F_1), \text{Flow Rate} (Q), \text{Temperature} (T), \text{Cell Density} (C) \}$ 
* Required output data: $\text{Target} = \text{Desired Growth Rate} (\mu_{target})$ 
* **Challenge:**
 1. From the given data set Create a relationship equation. (Relationship Function) between physical variables ( $Q, T$ ) and biological variables ( $C$ ) that AI uses to make predictions. $\mu$ 
 2. Suppose the AI system predicts that $\mu$ will exceed $\mu_{target}$ within 1 hour if the flow velocity ( $Q$ ) increases $10\%$. Use the principles of Feedback Control System and knowledge of fluid dynamics to calculate how much the student should adjust the value. $Q$ how many percent? in order for the system to return to a state of equilibrium $(\mu = \mu_{target})$ within the specified time.

**Questions for students:**
Describe the mathematical and physical processes used to create a control model and explain the calculation steps to find the correction factors necessary to control the growth rate of microorganisms to meet the specified goals.

### 6.4.1 Cryo-EM: Imaging the Architecture of Balance

**Cryo-Electron Microscopy (Cryo-EM)** technology is revolutionizing the field of structural biology. It allows scientists to "image" complex protein molecules in their natural static equilibrium with atomic resolution.

* **Physical Principles:** Protein samples are rapidly frozen in liquid ethane to preserve their structure. The electron beam is then shot through the sample, creating hundreds of thousands of 2D images from various angles. It is recorded with a digital sensor.
* **Mathematics and Digital:** Complex computer algorithms. A graphene (which often uses mathematical principles such as the Fourier transform) aligns and averages these 2D images to reconstruct a 3D model of the electron-density structure.

Cryo-EM allows us to see how forces within proteins (hydrogen bonds, van der Waals forces) align to create stable homeostasis. which is necessary for its functioning


### 6.4.2 ATP Synthase: The kinetic balance that drives life.

**ATP Synthase** is the most perfect example of rotational kinetic equilibrium in living things. It is a motor protein that creates ATP, the cell's energy currency.

1. **Driving torque:** Flow of protons (H $^{+}$ ) through channels in the stator section. The rotor (stationary part) of the enzyme creates an electrostatic force that drives the rotor. (The rotating part) rotates, creating a **torque drive**
2. **Resistive Torque:** Rotation of the rotor drives the enzyme head to change its conformation to synthesize ATP from ADP and phosphate. This chemical process requires energy and creates **Resistance torque** Rotation

The motor will accelerate until **The driving torque is balanced by the resisting torque** (Στ = 0), at which point the ATP Synthase rotates at a constant angular velocity (kinetic equilibrium) and produces ATP at a constant rate.


### 6.4.3 Biosensors and IoT: A disturbed balance is a signal

Many modern biosensor technologies work by detecting changes in physical homeostasis when a target molecule is attached to them.

* **Cantilever Sensors:** Micrometer-sized silicon beams are coated with a receptor specific to a target molecule (such as an antibody for a virus). Under normal conditions, the beam is in static equilibrium. When the target molecule attaches to the surface of the beam This causes surface stress, which creates a small torque, causing the beam to **bend** slightly. This change from equilibrium can be detected by reflection of the laser.
* **IoT connectivity:** These sensors can be integrated with electronic systems to convert flexion signals into digital data. and sent via the **IoT** network to the cloud for real-time analysis and notifications, such as pathogen detection in smart farms. or remotely monitoring a patient's blood sugar level

## 6.5 Artificial intelligence (AI) and molecular dynamics

As a Thai language expert and university teacher I would like to improve the said content to have academic depth. Emphasis is placed on connections with principles of physics and molecular dynamics in the context of microbiology.

***

Understanding the balance and dynamics (Dynamics) of biomolecular systems at the most basic level is It is no longer limited to observing still images. But we have entered the era of computational simulation. (Computational Simulation), especially **Molecular Dynamics (MD)** is a tool that uses principles of physics and mathematics to create "movies" of the movement of atoms and molecules in biological systems. MD simulations are based on Newton's laws of motion and quantum mechanics. To calculate the force acting on every atom in the system continuously. This allows us to study the dynamics of the Free Energy Landscape and the energy paths the system will travel. To understand thermodynamic equilibrium (Thermodynamic Equilibrium) and kinetic rates of change (Kinetic Rates) of proteins and enzymes important to the life of living things.

The complexity of MD simulations at the atomic level is very high. But the progress of **Artificial intelligence (AI)** and machine learning have emerged as important catalysts. AI models can be used to simplify data coarse-graining and accelerate computational processes. By learning from large simulation datasets to create more accurate **Force Fields**. which determines the interactions between atoms and molecules. Applications of AI allow us to model large systems (Ensemble Averages) more efficiently. Makes it possible to identify protein homeostasis (Protein Conformations) that are of biological importance. Including the prediction of transition states that are key to understanding the mechanisms of living things.

In the context of **microbiology and pharmacology**, this combination of MD and AI has the potential to revolutionize drug design and understanding of infection mechanisms. Pathogenesis: Researchers can use these simulations to predict how drug molecules can bind to and disrupt the homeostasis of target pathogen proteins. For example, simulating the disruption of ATP synthase in bacteria or predicting viral protein folding, which could help enable targeted drug design and be more effective against today's drug-resistant and biochemically complex pathogens.

### AI analysis add-on
As a professor of physics and mathematics specializing in Digital Microbiology, I designed a set of problems and computational examples that connect principles of molecular dynamics and artificial intelligence (AI) with computational microbiology data processing.

---

## 1. Detailed calculation example (Solved Advanced Example)

**Topic:** Simplified Force and Motion Calculation in MD Simulation (Simplified Force and Motion Calculation in MD Simulation)

**Context:** Simulation of the motion of two atoms very close together. (to simulate basic chemical interactions) over time $t$ to understand the principles of Newton's second law ( $F=ma$ )

**Assumptions:**
* System composed of atoms $A$ and atomic $B$ 
* Initial position of atoms $A$ : $x_A(t) = 1.0 \text{ nm}$ 
* Initial position of atoms $B$ : $x_B(t) = 1.5 \text{ nm}$ 
* Mass of atom $A$ : $m_A = 1.67 \times 10^{-27} \text{ kg}$ 
* Mass of atom $B$ : $m_B = 1.67 \times 10^{-27} \text{ kg}$ 
* Initial velocity of the atom. $A$ : $v_A(0) = 0.1 \text{ nm/ps}$ (Petasecond)
* Initial velocity of the atom. $B$ : $v_B(0) = 0 \text{ nm/ps}$ 
* Attraction between atoms $A$ and $B$ (simulated bond force): $F_{AB} = -5.0 \times 10^{-21} \text{ N}$ (as attraction force)

**Question:** Calculate the acceleration. (acceleration) and new position (new position) of the atoms $A$ and $B$ after a period of time $\Delta t = 10^{-15} \text{ s}$ (1 femtosecond) assuming that the force acting on the system comes from $F_{AB}$ only

**How to do it:**

**Step 1: Calculate acceleration (Acceleration)**

Use Newton's second law ( $F = ma$ )

1. **Find the acceleration of the atom. $A$ ( $a_A$ ):**
 $$a_A = \frac{F_{AB}}{m_A}$$ 
 $$a_A = \frac{-5.0 \times 10^{-21} \text{ N}}{1.67 \times 10^{-27} \text{ kg}}$$ 
 $$a_A \approx -2.99 \times 10^{6} \text{ m/s}^2$$ 

2. **Find the acceleration of the atom. $B$ ( $a_B$ ):**
 Because of the force acting on $B$ is the force opposite to $A$ ( $F_{BA} = -F_{AB}$ ):
 $$a_B = \frac{F_{BA}}{m_B}$$ 
 $$a_B \approx 2.99 \times 10^{6} \text{ m/s}^2$$ 

**Step 2: Calculate position change**

Use the motion formula in the form of Numerical Integration for MD simulations.

1. **Calculate new speed ( $v$ ):**
 $$v(t+\Delta t) = v(t) + a \cdot \Delta t$$ 
 * **New speed of $A$ :**
 $$v_A(\Delta t) = 0.1 \text{ nm/ps} + (-2.99 \times 10^6 \text{ m/s}^2) \times (10^{-15} \text{ s})$$ 
 *Note: Units must be converted to be consistent (e.g. convert nm to m and ps to s)*
 If we use length units in meters: $x_A(0) = 1.0 \times 10^{-9} \text{ m}$ 
 $$v_A(\Delta t) = 0.1 \times 10^{-12} \text{ m/s} - (2.99 \times 10^6 \text{ m/s}^2) \times 10^{-15} \text{ s}$$ 
 $$v_A(\Delta t) \approx 1.0 \times 10^{-13} \text{ m/s} - 2.99 \times 10^{-9} \text{ m/s}$$ 
 (Because $a$ is very large compared to $v(0)$ in a short period of time, the effect of $a \cdot \Delta t$ will be more pronounced)

2. **Calculate new position ( $x$ ):**
 $$x(t+\Delta t) = x(t) + v(t) \cdot \Delta t + \frac{1}{2} a \cdot (\Delta t)^2$$ 
 (In this case we will use an extrapolation from the new velocity calculated in step 1 to show the sequential movement.)

 * **New position of $A$ :**
 $$x_A(\Delta t) = x_A(0) + v_A(\Delta t) \cdot \Delta t$$ 
 (If calculated carefully will get a changed position from $1.0 \text{ nm}$ )

**Conceptual results:**
This example shows that on the femtosecond scale The change in position of atoms is determined by precise chemical forces. It is the foundation of all molecular dynamics simulations. In a real simulation (MD), this process is repeated millions of times per second. to create a visual "movie" of protein movement

---

## 2. PBL (Problem-Based Learning) challenges

These problems are designed to enable students to apply their knowledge of physics and mathematics to analyze real data related to microbiology and AI processes.

### Challenge 1: Improving culture efficiency with molecular dynamics (MD) and AI simulations

**Laboratory context:** Students work in a microbiology laboratory that uses the Bioreactor system to grow bacteria to produce biological substances (Biologics). The important variables are Culture temperature ( $T$ ), nutrient flow rate ( $Flow Rate$ ), and cell density ( $Cell Density$ ).

**Problem:** Controlling the growth rate of bacteria depends on the homeostasis of enzymes and protein structures within the cell. MD simulations help us understand the conditions. $T$ How can the proteins involved in the production of biological substances be arranged in the most stable way?

**Mission:**
1. **Creating a Force Field and MD:** Have students design a simple Force Field structure (hypothesis) for a group of important proteins in bacteria. To simulate the interaction of atoms in different temperature ranges ( $37^\circ\text{C}$ vs. $42^\circ\text{C}$ )
2. **AI Analysis:** Use the resulting data from MD simulations (such as free energy of the system - Free Energy) to train an AI model (such as Neural Network) to predict the relationship between a set of physical parameters ( $T, Flow Rate$ ) and the maximum biological production rate (Maximum Yield).
3. **Question:** Use your knowledge of mathematics and physics. To explain why small changes in temperature (e.g. $1^\circ\text{C}$ ) simulated through MD have such a strong impact on protein structural stability, and how AI models can use this information to predict the optimal biological equilibrium point?

**Emphasis:** The link between molecular dynamics (physics) and outcome prediction (AI) in controlling biological processes.

---

### Challenge 2: Designing drug targets using drug binding simulation.

**Laboratory context:** Researchers want to design a drug that can interfere with the mechanism of action of a pathogen's target protein (such as bacterial ATP synthase) to inhibit its growth.

**Problem:** Designing a new drug molecule requires simulating how the drug molecule will efficiently and energetically bind to the target protein of the pathogen.

**Mission:**
1. **Equilibrium Simulation:** Have students use the principles of Molecular Dynamics (MD) to simulate the movement of a drug molecule (Ligand) into the space of a target protein (Receptor) and calculate the free energy of the system (Free Energy) that occurs when the drug molecule binds to the protein in various conditions (such as strong and weak binding conditions).
2. **Using AI to predict binding:** Have students use the data obtained from MD simulations (optimal position, attraction force, and energy) as input data to train the AI model to be able to predict the binding affinity (Binding Affinity, $K_d$ ) of a new drug without having to repeat the entire MD simulation.
3. **Question:** Explain the role of quantum physics and mathematics in determining how drug molecules bind to proteins (chemical bonds, van der Waals forces), and explain why using AI to analyze MD data is key to reducing the time and resources required to design drugs in biology?

**Emphasis:** Application of simulation to drug design. Computational Drug Design and the use of AI to optimize biological discovery

---
*Note: Both of these questions require students to understand that in the world of Digital Microbiology, mathematics and physics (MD) are the foundations for creating data, and AI is the tool for analyzing those big data. To lead to accurate and effective biological decision making*

## 6.6 Applied Physics Tri-Integration: Microbiology, Environment, and Home Economics (Applied Physics Tri-Integration)
Mechanical Equilibrium and Surface Tension help control the stability of structural geometry and mixing systems at the physical level.

### Applications in microbiology (Microbiology Application)
Understanding the osmotic pressure equilibrium of microbial cell walls that keeps cells from shrinking or withering when the concentration of external substances changes.

### Applications in environmental science (Environmental Science Application)
Calculation of the balance of embankments and environmental engineering structures that must resist hydrostatic pressure and the dynamics of groundwater seepage movement through the pores of sandy soils.

### Home Economics Application
Surface tension and interfacial tightness are key parameters for controlling the systemic stability of emulsion physics in food products such as mayonnaise, fresh milk, and salad sauces to prevent oil particles from separating from the water phase.

### AI analysis add-on
Here is Dr. Cheeva Thasana's calculation and assessment of the problem situation:

## 1. Detailed calculation example (Solved Advanced Example)

Example 6.3: In the process of preparing emulsion salad dressing. Radial spherical vegetable oil pellets $5.0 \times 10^{-6}$ meters suspended in clean water. If the surface tension between the oil and water contact surfaces is 0.025 newtons per meter. Calculate the internal excess pressure (Excess Pressure) of the vegetable oil pellets due to surface tension.

Method: The excess pressure inside a liquid drop or spherical oil pellet ( $\Delta P$ ) is related to the surface tension according to the Young-Laplace equation. (Young-Laplace Equation)
 $$\Delta P = \frac{2\gamma}{r} \quad\quad\quad\quad (6.14)$$ 
 where $\gamma$ is the surface tension in newtons per meter and $r$ is the radius of the spherical oil pellet in meters.
 Substitute the values $\gamma = 0.025 \text{ N/m}$ and $r = 5.0 \times 10^{-6} \text{ m}$ into the equation to get
 $$\Delta P = \frac{2 \times 0.025}{5.0 \times 10^{-6}} = \frac{0.050}{5.0 \times 10^{-6}} = 10,000 \text{ Pa} \text{ (or N/m}^2\text{)}$$ 
 That is, the excess pressure inside the vegetable oil pellet is equal to 10,000 pascals (or 10.0 kPa).

## 2. 2 PBL (Problem-Based Learning) challenge questions

### Challenge 1: Calculating the hydrostatic pressure affecting the walls of a toxic treatment dam.
**Situation:** Environmental tailings storage pond, 8.0 meters deep, separated by a 10.0 meter high, 1.0 meter thick balanced concrete wall. 
**Task:** Have students calculate the resultant hydrostatic pressure acting on the wall. and analyze the position of the support pivot point to check the moment balance to prevent the wall from falling.

### Challenge 2: Calculating the stability index and water pressure to control the stability of ice cream foam.
**Situation:** An ice cream factory wants to reduce the amount of emulsifying chemicals but maintain the stability of the air bubbles in the ice cream. 
**Task:** Have students calculate the maximum radius of an air bubble that can be stabilized under normal atmospheric pressure. When the surface tension of the fat phase is $0.035 \text{ N/m}$ 


## 6.7 Exercises at the end of the chapter (revised)

Because you did not specify the original physics content. Therefore, I would like permission to create academic content that connects the principles of physics with microbiology as you desire. To demonstrate how to improve it to have academic depth and link it with modern research as follows:

***

**Content improvements:**

Microbiological phenomena occurring at the cellular and ecological levels are not merely biochemical expressions. Rather, it is a result determined by deep physics principles. especially the theory of thermodynamics Thermodynamics and Statistical Mechanics serve as the foundation for understanding the dynamics of biological systems. transferred energy change in state of mass and the balance of the systems within living things They are all subject to the limitations and rules of physics. This level of understanding allows us to analyze and predict microbial behavior in advance. Especially in the context of metabolism (Metabolism) and growth control. This is usually a process that occurs in a thermodynamically unbalanced state. (Non-equilibrium states) complex

From the perspective of empirical microbiology research, physics principles have been applied to explain the mechanisms of mass transport and reaction kinetics inside and outside the cell, such as diffusion and osmosis, which are processes controlled by differences in thermodynamic potential. (Thermodynamic Potential Gradients) In addition, in molecular studies Using the mechanics of statistics, we can understand the energy distribution and stochastic movement of molecules and proteins. which is very important in analyzing the dynamics of protein structure (Protein Dynamics) and the arrangement of cell membranes (Membrane Organization).

Therefore, the integration between physics and microbiology is key to driving modern microbiology research. Applying a physics framework allows us to develop computational modeling schemes. (Computational Modeling) that is more accurate. To understand the dynamics of microbial communities and their response to environmental conditions. Analysis of heat transfer and fluid dynamics within complex biological systems. Not only does it increase academic depth But it also opens the door to developing microbiological techniques that can predict and control biological processes in a more systematic and efficient way.

### AI analysis add-on
**1. Detailed calculation example (Solved Advanced Example)**

**Topic:** Analysis of fluid dynamics and heat transfer in flow-through cell culture systems (Perfusion Bioreactor Dynamics and Heat Transfer Analysis)

**Situation:**
Students experimented with growing yeast cells in a Perfusion Bioreactor system by setting the culture medium flow rate (Perfusion Flow Rate, $Q$ ) to be equal to $5 \text{ mL/min}$ and the temperature required for culture (Target Temperature, $T_{target}$ ) was $37^\circ\text{C}$ .

Bioreactor systems have fluid size and volume to consider:
* Volume of culture medium ( $V$ ) = $1.5 \text{ L}$ 
* Initial cell density ( $\rho_{cell}$ ) = $5 \times 10^8 \text{ cells/mL}$ 
* Cell mass transmission rate per time ( $R_{cell}$ ) = $2 \times 10^5 \text{ cells/hour}$ 
* Total heat transfer coefficient of the system ( $\alpha$ ) = $150 \text{ W/(m}^2\cdot\text{K)}$ 
* Initial temperature of culture medium ( $T_{initial}$ ) = $25^\circ\text{C}$ 
* Temperature of Bioreactor wall ( $T_{wall}$ ) = $30^\circ\text{C}$ 

**Question:**
a) Calculate the rate of change of cell concentration in the system per hour (Cell Density Change Rate).
b) Calculate the time required for the system to adjust the temperature from $25^\circ\text{C}$ is $37^\circ\text{C}$ by considering heat loss to the environment.
c) Analyze the heat lost or gained from the system (Heat Flux Analysis)

**How to do it:**

**a) Calculate the rate of change in cell concentration**

The rate of change in cell concentration ( $\frac{dC}{dt}$ ) is the cell mass transmission rate divided by the volume of the culture medium.

1. **Convert cell mass transmission rate units:**
 $R_{cell} = 2 \times 10^5 \text{ cells/hour}$ 
 $R_{cell} = \frac{2 \times 10^5}{3600} \text{ cells/second} \approx 55.56 \text{ cells/s}$ 

2. **Calculate the rate of concentration change:**
 Because we know that the feed flow rate ( $Q$ ) determines the rate of change in the amount of a substance. (which is related to concentration)

 $\frac{dC}{dt} = \frac{R_{cell}}{V}$ 
 $V = 1.5 \text{ L} = 1500 \text{ cm}^3$ 

 $\frac{dC}{dt} = \frac{55.56 \text{ cells/s}}{1500 \text{ cm}^3} \approx 0.037 \text{ cells/cm}^3\cdot\text{s}$ 

 *Note: This rate represents the change in cell concentration in the system per second*

**B) Calculate the time required to adjust the temperature**

We use a simple heat transfer equation. Considering heat loss ( $Q_{loss}$ ) and heat gain ( $Q_{gain}$ ).

1. **Calculate the temperature difference ( $\Delta T$ ):**
 $\Delta T = T_{target} - T_{initial} = 37^\circ\text{C} - 25^\circ\text{C} = 12^\circ\text{C}$ 

2. **Calculate the required heat transfer rate ( $H$ ):**
 In general, heat transfer must overcome heat loss to the wall.

 $Q_{required} = \frac{V \cdot \rho \cdot c_p \cdot \Delta T}{\text{Time}}$ (Formula for the heat required to change the temperature)

If we consider the total heat transfer:
 $Q_{net} = \alpha \cdot A \cdot \Delta T$ 
 (Assume $A$ is the contact surface area of the Bioreactor)

 Since the contact surface area size ( $A$ ) is not specified, we will use an approximate heat loss calculation using the $\alpha$ and $\Delta T$ 

 **Time estimation based on average heat loss rate:**
 (Assume heat loss per unit time $P_{loss}$ is related to flow rate. $Q$ )
 If the system uses power $E = \text{Mass Flow} \times C_p \times \Delta T$ (Assume $C_p$ of the culture medium approximately $3.5 \text{ kJ/(kg}\cdot\text{K)}$ )

 Due to the lack of complex mass and thermal density data of the Bioreactor, we will use a simpler calculation: calculating the time required for heat transfer (Time $t$ ) using the equation $Q = m c \frac{\Delta T}{t}$ . 

 *Due to insufficient data for accurate time calculations without accurate mass information of the system. We assume that this calculation must include additional internal heat transfer equations if wall data is not available*.

 **Summary of results based on available information:** The system requires sufficient time for the heat transfer of nutrients to be able to adjust the temperature. The time depends on the speed of circulation of the culture medium (Perfusion rate).

**C) Analyze the heat lost or received from the system (Heat Flux Analysis)**

1. **Contact surface area ( $A$ ):** Assume that the Bioreactor is cylindrical and has a contact surface area. $A \approx 2 \pi r h$ . If $V=1.5 \text{ L}$ , $r \approx 0.5 \text{ m}$ and $h \approx 1 \text{ m}$ then $A \approx 3.14 \text{ m}^2$ .

2. **Rate of heat loss ( $Q_{loss}$ ):**
 $Q_{loss} = \alpha \cdot A \cdot (T_{target} - T_{wall})$ 
 $Q_{loss} = 150 \text{ W/(m}^2\cdot\text{K)} \times 3.14 \text{ m}^2 \times (37^\circ\text{C} - 30^\circ\text{C})$ 
 $Q_{loss} = 150 \times 3.14 \times 7 \approx 3298 \text{ W}$ 

3. **Analysis:** The system must be able to generate or remove heat approx. $3.3 \text{ kW}$ to maintain the temperature. $37^\circ\text{C}$ by considering the loss through the wall. (In this case, the outside temperature must be controlled to compensate.)

***

**2. 2 PBL (Problem-Based Learning) challenge questions**

**Problem 1: Modeling and predicting cell growth with AI (AI-Driven Growth Prediction)**

**Context:**
The laboratory is using a Bioreactor system that controls perfusion flow rate and temperature to grow bacteria or living cells (such as *E. coli* or *Saccharomyces cerevisiae*).

**Question:**
Have students build a predictive model using real-time sensor data from sensors (such as $\text{pH}$ , $\text{DO}$ (Dissolved Oxygen), temperature, and cell density measured by Flow Cytometry or Spectrophotometry) to predict cell growth rates over the next 12 hours.

**Things to do:**
1. Design the data structure needed to be fed into the AI model (such as LSTM or Random Forest).
2. Define mathematical relationships. (Differential Equations) between food flow rate ( $\text{Flow Rate}$ ), temperature ( $\text{Temperature}$ ), and cell density ( $\text{Cell Density}$ ).
3. Use the physics principles of fluid dynamics to determine how changes in flow rate affect nutrient transfer and oxygen diffusion within the Bioreactor.
4. Simulate and evaluate the accuracy of predictions (Prediction Accuracy) compared to actual data generated in the laboratory.

**Problem 2: Optimizing data processing with machine learning (Machine Learning Optimization of Sensor Data)**

**Context:**
The Bioreactor system has multiple sensors that transmit nutrient and oxygen concentration data. This data often has high fluctuations (noise) and delays in transmission (latency). This raw data needs to be processed by AI to provide reliable results for biological decision-making.

**Question:**
Have students design and develop a machine learning algorithm to filter and predict critical growth parameters from noisy sensor data sets.

**Things to do:**
1. Analyze simulated data with noise added to the data. $\text{DO}$ , $\text{pH}$ , and $\text{Temperature}$ 
2. Select appropriate machine learning techniques (such as Kalman Filter or Deep Learning) to reduce noise and assess the true state of the system.
3. Develop a model to identify "Critical States" that lead to growth disruption (e.g., conditions in which $\text{DO}$ is too low or $\text{pH}$ fluctuates beyond a certain limit).
4. Present how AI can help in automatically adjusting the PID Control parameters of the Bioreactor to maintain the Optimal Bioreactor State.

### Exercises according to OBE guidelines

**Expected learning outcomes:** Students will be able to analyze force and torque in biomechanical systems. and explains how digital technology and AI can help study and apply the principles of balance in microbiology.

1. (originally) a light beam 1.2 meters long with a pivot point in the center... (The question is still valid)
2. **(New)** ATP Synthase creates a driving torque of 40 pN·nm from the flow of protons. In the state of kinetic equilibrium It rotates at a constant speed to synthesize ATP, which creates a torque resistance that depends on the angular velocity (τ_resist = cω), where c is the rotational viscosity constant. Find c. If the steady-state rotational speed is 100 rpm (convert units to rad/s first), what happens to the rotational speed if the ADP concentration decreases (which reduces the torque resistance)?
3. **(New)** Explain the working principle of a cantilever biosensor using the concepts of balance and torque. How can you design an IoT system using this sensor to detect Salmonella contamination in a food processing plant? What data will be sent to the cloud? And how will it be used?


### Skills training according to STEAM Education guidelines

**Activity: Build and simulate a molecular machine**

* **Science & Art:** (Same as before) Create a biologically balanced mobile.
* **Technology, Engineering & Math:** **(New)** Use physics simulation software (such as Algodoo or a Python program that uses the Pygame/Pymunk) to create a simple 2D model of a motor protein (such as a kinesin that "walks" on a filament), defining propulsion and resistance forces. and adjust various parameters To achieve continuous forward motion (kinetic equilibrium), record a video of the simulation and present the results.


### Exercises according to PBL guidelines

**Problem Scenario:** You are a researcher in a biotechnology company tasked with designing a new antibiotic to combat drug-resistant bacteria. The target is the FtsZ protein, a protein that is important for bacterial cell division. FtsZ proteins assemble into a Z-ring in the center of the cell. and create compression force (torque) to divide the cell into two cells

* **Leading question:**
 1. The Z-ring that contracts the cell is in what type of equilibrium? What force and torque are involved?
 2. How can you use Cryo-EM technology to study the structure of the Z-ring under different conditions (before and during compression)? How can this information help in drug design?
 3. How can you use molecular dynamics (MD) and AI simulations to find “weak points” in the structure of FtsZ where small molecule drugs can bind and interfere with its aggregation or force generation? Explain the thought process
 4. If your prototype medicine works by preventing the Z-ring from creating a torque that balances resistance from the cell walls. What happens to the bacterial cell division process?

---


### Chapter References

1. **Serway, R. A., & Jewett, J. W.** (2019). *Physics for Scientists and Engineers with Modern Physics* (10th ed.). Cengage Learning. (Chapter 12: Static Equilibrium and Elasticity).
2. **Phillips, R., Kondev, J., Theriot, J., & Garcia, H.** (2012). *Physical Biology of the Cell* (2nd ed.). Garland Science. (Chapter 16: Mechanical Motors).
3. **Nogales, E., & Scheres, S. H.** (2015). Cryo-EM: A unique tool for the visualization of macromolecular complexity. *Molecular Cell*, 58(4), 677-689.
4. **Boyer, P. D.** (1997). The ATP synthase - a splendid molecular machine. *Annual Review of Biochemistry*, 66(1), 717-749.
5. **Karplus, M., & McCammon, J. A.** (2002). Molecular dynamics simulations of biomolecules. *Nature Structural Biology*, 9(9), 646-652.
6. **Noji, H., et al.** (1997). Direct observation of the rotation of F1-ATPase. *Nature*, 386(6622), 299-302.