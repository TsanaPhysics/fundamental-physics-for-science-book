# Chapter 4: Dynamics: Controlling Forces in the Microbial World with Digital Tech and AI

 ![ภาพประกอบบทที่ 4](./images/ch04.png) 
*Image 4.1: AI-powered Molecular Dynamics simulation showing the interaction of a bacterial adhesin protein with a receptor protein on a host cell. This allows researchers to design drugs that can precisely block this adhesion*.

## Chapter teaching management plan
### Content topic
1. Dynamics: From Newton's Laws to Digital Control
2. Measuring and controlling the adhesion force of bacteria (AFM, Optical Tweezers)
3. Forces in fluids and cell separation too. Microfluidics (DLD, Inertial Microfluidics)
4. Artificial intelligence and molecular dynamics simulation (AI-driven Molecular Dynamics)

### Behavioral objectives
When you have finished studying this chapter Students can:
1. Explain and apply Newton's laws of motion to correctly analyze forces acting on microorganisms.
2. Explain the working principles of AFM and Optical Tweezers in measuring and creating force-distance graphs. (Force-Distance Curve)
3. Design and analyze basic parameters of the chip. Microfluidics (DLD) for size-based cell sorting
4. Explain the role of AI (MLFFs) in creating accurate and rapid molecular dynamics models.

### Teaching methods and learning activities
1. Lecture on microbial dynamics and nanoscale force measurement.
2. Demonstration of molecular dynamics simulation software and use of AI.
3. Group activity: Design the position of pillars in a DLD chip for cancer cell separation.
4. Discussion of case study on adhesion of *E. coli* to host cells.

### Teaching media
1. Teaching documents, Chapter 4
2. Animated video showing AFM operation and cell separation in Microfluidics
3. Molecular Dynamics simulation program or sample simulation results
4. Digital design toolkit (2D CAD/Inkscape)

### Measurement and evaluation
1. Drawing and analyzing Free-Body Diagram of cells under various types of force.
2. Evaluation of DLD chip design and presentation of critical size calculation problem.
3. Answering questions in PBL situations on Inhibitor drug design and AFM testing.

---

## 4.1 Dynamics: From Newton's Laws to Digital Control

**Dynamics** in a physics context is the study of the relationship between force and movement. (Acceleration), which is enshrined in Newton's three laws of motion. These laws are not just classical theories. It is a mathematical and computational foundation used to understand physical phenomena at a subtle level. This is especially true in modern microbiology and biophysics research. This understanding of dynamics allows us to model and predict the behavior of complex systems at the nano and micro scales.

Application of these principles in biological systems This is especially important in fluid systems. This is especially true when considering conditions with a very low Reynolds number ($Re$), which is a common condition in nanofluid and microbial dynamics. In such conditions, viscous forces dominate over inertia. As a result, the movement behavior of cells and fluid particles is controlled primarily by fluid friction. This principle is an important basis for designing techniques. **Microfluidics** to control the flow and arrangement of cells In particular, creating a mechanism to retain and control the movement of bacteria through **Hydrodynamic trap (Hydrodynamic Traps)** which uses the creation of different viscous forces to hold cells in a specified position without the need for a rigid physical structure.

Moreover, the second law ( $\Sigma F = ma$ ) is the core of computational simulation. Computational Modeling, everything from predicting the spread of microbial spores in fluid environments to molecular dynamics (MD) simulations, which allow us to study the interactions of atoms and molecules at the smallest scale in proteins and cell membranes. The Third Law is also the fundamental mechanism that describes microbial movement (such as fluid repulsion), and is the physics principle behind important nanoscale force measurement tools such as Optical Tweezers and Atomic Force Microscopy (AFM), which allow researchers to measure and control molecular and cell physics interactions at scales previously unavailable in modern microbiology.

### AI analysis add-on
As a professor of physics and mathematics with expertise in Digital Microbiology, I present a sample calculation and design challenge that connects Newtonian dynamics with microscopic applications and digital data processing.

---

## 1. Detailed calculation example (Solved Advanced Example)

**Topic:** Particle Dynamics Simulation in Microfluidics Systems

**Context:** Researchers are designing a microfluidic system to separate small bacterial cells (approximately $5 \mu m$ ) using the principles of the first law (Low Reynolds Number) and the second law ($\Sigma F = ma$) to calculate fluid resistance and the force required to control cell movement.

**Question:**
Give the bacteria (particles) a diameter $d = 5 \mu m$ and moves in a viscous fluid with an average flow rate. $Q = 10 \mu L/min$ Calculate the acceleration ( $a$ ) required for bacteria to move through the designed channel. It is assumed that the fluid flow rate can be used as a proxy for the cell flow velocity. (Assume that the speed of the cell is $v = 10 \mu m/s$ ) and the viscosity of the fluid is $\eta = 1 \text{ mPa}\cdot\text{s}$ 

**Calculations:**

**Step 1: Calculation of viscous force**
In the Low Reynolds Number condition (Re $\ll 1$ ), viscous force ( $\text{Drag Force, } F_d$ ) is the main force controlling cell movement.

 $$F_d = 6 \pi \eta R L v$$ 
*where $R$ is the cell radius, $L$ is the channel length, and $v$ is the velocity*

We will consider the resistance force generated by the cell's surface contact with the fluid. (using reasonable approximation for the conditions Microfluidics)

* Cell radius ( $R$ ): $5 \times 10^{-6} \text{ m} / 2 = 2.5 \times 10^{-6} \text{ m}$ 
* Viscosity ( $\eta$ ): $1 \text{ mPa}\cdot\text{s} = 1 \times 10^{-3} \text{ Pa}\cdot\text{s}$ 
* Speed ( $v$ ): $10 \times 10^{-6} \text{ m/s}$ 
* Assume the channel length ( $L$ ) that the cell traverses: $100 \mu m = 100 \times 10^{-6} \text{ m}$ 

 $$F_d = 6 \pi (1 \times 10^{-3} \text{ Pa}\cdot\text{s}) (2.5 \times 10^{-6} \text{ m}) (100 \times 10^{-6} \text{ m}) (10 \times 10^{-6} \text{ m/s})$$ 

 $$F_d \approx 4.71 \times 10^{-16} \text{ N}$$ 

**Step 2: Calculating acceleration (Acceleration) using the second rule ( $\Sigma F = ma$ )**
Assume that the net driving force ( $F_{net}$ ) acting on the cell is $10^{-15} \text{ N}$ (which includes driving force and resistance force)

 $$\Sigma F = m a$$ 

* Cell mass ( $m$ ): calculated from cell volume and molecular mass. (Assume that the density $\rho = 1 \text{ g/cm}^3$ ):
 $$V = \frac{4}{3} \pi R^3 = \frac{4}{3} \pi (2.5 \times 10^{-6})^3 \approx 6.54 \times 10^{-17} \text{ m}^3$$ 
 $$m = \rho V = (1000 \text{ kg/m}^3) \times (6.54 \times 10^{-17} \text{ m}^3) \approx 6.54 \times 10^{-14} \text{ kg}$$ 

* Calculate acceleration ( $a$ ):
 $$a = \frac{\Sigma F}{m} = \frac{10^{-15} \text{ N}}{6.54 \times 10^{-14} \text{ kg}}$$ 

 $$a \approx 0.0153 \text{ m/s}^2$$ 

**Result:** The acceleration that the cell receives is $0.0153 \text{ m/s}^2$ which shows that Even in systems with very low Reynolds numbers, computational dynamics remains the cornerstone for controlling microbial motion at the nanometer scale.

---

## 2. Two PBL (Problem-Based Learning) challenges for students.

These challenges aim to enable students to integrate knowledge of dynamics with experimental design and digital data processing.

### Challenge 1: Designing a Microfluidic System for Cell Sorting Using First Law Principles (Inertia)

**Problem situation:**
The Digital Microbiology Laboratory wants to design a microfluidic system to separate type A bacteria (size $5 \mu m$ ) from type B bacteria (size $3 \mu m$ ) using the principle of **Hydrodynamic trap (Hydrodynamic Traps)** which relies on differences in viscous forces (Stokes' Law)

**Mission:**
1. **Design:** Students must design an appropriate flow channel structure (Channel Geometry) and flow rate ( $Q$ ) to ensure that type A bacteria are kept in the stagnation point while type B bacteria are swept away. By specifying that the viscosity of the fluid is $\eta = 1 \text{ mPa}\cdot\text{s}$ 
2. **Calculate force:** Calculate the difference in resistance force required ( $\Delta F_d$ ) between cell A and cell B to achieve the desired separation.
3. **Digital Integration:** Introduces the idea of using data from sensors (such as flow rate and pressure) together with mathematical models. (Second Rule) To develop an AI algorithm that can analyze images of trapped cells. To check the separation accuracy of the real system.

**What students will need to prove:** Understanding why the first law is key to controlling cell separation in low Reynolds number conditions and linking dynamics to digital imaging processing.

### Challenge 2: Molecular Dynamics Simulation and Data Processing from Optical Tweezers (Rule of Thirds)

**Problem situation:**
The researchers used **Optical Tweezers** to measure forces acting on protein molecules (i.e. protein folding), using the third law (action = reaction) to measure nanoscale forces.

**Mission:**
1. **Simulation:** Use the principles of Molecular Dynamics (MD) and the second law ( $\Sigma F = ma$ ) to model the dynamics of a short protein chain (Polypeptide Chain) with a length of $N=50$ atoms by setting the initial force. and simulate the movement of molecules under a given tensile force.
2. **Data analysis:** Assuming that the movement of atoms is recorded at each time period ( $x_i, t_i$ ), students must develop a method for processing large data sets (Big Data) obtained from Optical Tweezers to extract the average velocity of proteins. (which involves applied force) using mathematical techniques (such as signal filtering and velocity estimation)
3. **Digital Interpretation:** Develop image and data processing steps to use AI/Machine Learning to predict the folding state of proteins based on analysis of the relationship between forces. (third law) and measured molecular motion

**What students must prove:** Ability to use aerodynamic principles. (Third Law) in simulating atomic-level interactions and using digital skills to transform physical data. (Force/Position) into biological data that can be interpreted.

## 4.2 Application: Measuring and controlling the adhesion force of bacteria.

Adhesion between bacteria and surfaces is a fundamental mechanism that drives the initiation of infection and the formation of biofilm, a complex structure critical to disease pathology. Understanding and controlling these molecular adhesive forces is therefore central to biomedical and physical microbiology. Advanced digital technology has allowed us to precisely measure and analyze the physical interactions between bacteria and surfaces. This allows us to precisely identify and design biological adhesion mechanisms.

Nanophysical techniques have played an important role in directly measuring intermolecular and cellular adhesion forces. **Atomic Force Microscopy (AFM)** uses the principle of measuring contact mechanics using the tip of a nano-sized needle (Cantilever) that is fixed to the bacterial cell. To study the interaction of adhesive forces between surfaces and cell structures. Measuring the bend of the needle tip as it is retracted allows us to establish **Force-distance graph (Force-Distance Curve)** which is important information in evaluating the maximum adhesive force (Adhesive Force) and the energy involved in breaking molecular bonds. This reveals the energetic mechanism that drives adhesion between bacteria and surfaces.

Additionally, **Optical Tweezers** are a powerful tool for non-contact force sensing and manipulation, using a laser beam to create a "light trap" that can capture and move micron-sized objects such as bacterial cells. or a molecule coated with adhesin protein. Measures the displacement of an object that is pulled away from the center of the light trap when an external force is applied. It allows us to precisely measure adhesive forces on the piconewton (pN) scale. This technique not only helps us understand the mechanics of molecular movement in biological systems, But it also provides a way to analyze the mechanisms of molecular motors and the relaxation of protein structures involved in bacterial adhesion. This is essential insight for future development of biomaterials and infection control.

### AI analysis add-on
As a professor specializing in physics, mathematics, and digital microbiology, I would like to present computational examples and challenging problems connecting nanomechanics and biofilm biophysics.

---

## 1. Detailed calculation example (Solved Advanced Example)

### Topic: Calculation of grip strength measured with optical tweezers.

**Situation:**
The researchers wanted to measure the adhesion force ($F_{adh}$ ) between bacterial cells coated with adhesin protein and a solid surface, using a technique called Optical Tweezers that capture and move bacteria with a laser beam.

**Required information:**
1. Focal length of the laser beam used to create the light trap ( $f$ ): $0.5 \text{ mm}$ 
2. Laser wavelength ( $\lambda$ ): $633 \text{ nm}$ 
3. Mass of bacteria ( $m$ ): $1.5 \times 10^{-15} \text{ kg}$ 
4. Value of acceleration (Acceleration, $a$ ) that is measured when there is an external force acting ( $F_{adh}$ ): $4.5 \times 10^{-12} \text{ m/s}^2$ 
5. The length of the path taken by the bacteria away from the center of the light trap ( $\Delta x$ ): $50 \text{ nm}$ (measured displacement)

**Question:**
Calculate the magnitude of the adhesive force ( $F_{adh}$ ) acting on the bacteria in piconewtons ( $\text{pN}$ ) and analyze the physics meaning of this value.

**How to do it:**

**Step 1: Calculate the traction force ( $F_{adh}$ )**

In Optical Tweezers, the motion of an object (bacteria) is the result of a balance between an external force ( $F_{adh}$ ) and a tension force generated by the light field (Optical Trap Force, $F_{trap}$ ), which can be estimated from the measured acceleration value ( $a$ ) according to Newton's second law ( $F = ma$ ).

 $$F_{adh} = m \cdot a$$ 

Substitute the value:
 $$F_{adh} = (1.5 \times 10^{-15} \text{ kg}) \cdot (4.5 \times 10^{-12} \text{ m/s}^2)$$ 
 $$F_{adh} = 6.75 \times 10^{-27} \text{ N}$$ 

**Step 2: Convert units to piconewtons ( $\text{pN}$ )**

Because $1 \text{ pN} = 10^{-12} \text{ N}$ :
 $$F_{adh} = 6.75 \times 10^{-27} \text{ N} \times \left(\frac{10^{12} \text{ pN}}{1 \text{ N}}\right)$$ 
 $$F_{adh} = 6.75 \times 10^{-15} \text{ pN}$$ 

**Results:**
The measured adhesion force between the bacteria and the surface is $6.75 \times 10^{-15} \text{ pN}$

**Physical Analysis:**
This value represents the force required to overcome the adhesive force of the adhesin protein between the bacteria and the surface. If we assume that this force is the force involved in forming a chemical bond between the bacteria and the surface. This measurement allows us to quantify the binding energy through thermodynamic relationships. This provides basic information for designing inhibitors to control infection and biofilm formation.

---

## 2. 2 PBL (Problem-Based Learning) challenge questions

These questions focus on helping students integrate their knowledge of biology. (Microbiology), Physics (Nanoscale Mechanics) and Data Science (AI/Data Science) in a real laboratory context.

### Challenge 1: Adhesion Force Modeling and AI Prediction

**Context:**
A microbiology laboratory wants to understand how environmental factors (temperature, $\text{pH}$ , and medium viscosity) affect the strength of biofilms that form. and want to create a predictive model to control the growth of pathogens.

**Mission (Task):**
1. Design an experiment using the Optical Tweezers technique to measure the adhesion force of bacteria to the surface of a culture medium (such as a nanotextured polymer) under different variable conditions (temperature, $30^{\circ}\text{C}, 37^{\circ}\text{C}, 42^{\circ}\text{C}$ and $\text{pH} 6.5, 7.4, 8.0$ ).
2. Compile the adhesion force data set ( $F_{adh}$ ) obtained from Optical Tweezers to at least 100 data points.
3. Use machine learning techniques (such as Random Forest or Neural Network) to create a model that can predict the relationship between environmental variables (temperature, $\text{pH}$ ) and the maximum adhesion force ( $F_{adh, \text{max}}$ ).
4. Analyze and present whether the AI model can identify the "Critical Adhesion Point" that causes infection. and offer policy recommendations in microbiology

**Discussion Questions:**
* What are the physics and mathematical challenges in converting piconewton motion data into predictable biological properties?
* How do you design feature engineering so that AI can accurately distinguish the effects of chemical forces (Adhesion) from the effects of fluid dynamics (Fluid Dynamics)?

### Challenge 2: Designing a biofilm control system using flow and external forces.

**Context:**
in the industrial biofilm production process It is necessary to control the flow rate of nutrients (Flow Rate) and the speed of bacteria in the system to control the density of the biofilm that forms.

**Mission (Task):**
1. Design a simulation system that combines fluid dynamics and solid mechanics to predict the density of biofilm ( $\rho_{\text{biofilm}}$ ) that forms when bacteria flow through a nano-surface filter. (Nanostructured Surface)
2. Determine the physics equation that links fluid flow rate ( $\dot{Q}$ ) and adhesion force ( $F_{adh}$ ) to the rate of biofilm formation.
3. Use simulation results to suggest ways to design flow mechanisms or the use of external forces (e.g., using continuous optical Tweezers) to most effectively "break" or "improve" bacteria's adhesion to surfaces.

**Discussion Questions:**
* Assuming that the adhesion force is proportional to the fluid pressure ( $\text{Pressure}$ ), how can you use the principle of energy balance to determine the upper limit of the flow rate that maintains the purity of the surface?
* If AI is used to control this system, how would you let the AI ​​learn from force data and flow rate data so that the AI ​​can adjust control system parameters (such as pump speed) in real time to prevent infection?

## 4.3 Applications: Forces in fluids and cell separation. Microfluidics

Fluid dynamics is the cornerstone for understanding the interactions between living things (such as cells) and fluid media at the microscopic level. The movement of cells within a fluid channel is controlled by fundamental forces such as drag force and lift force. The calculation of these forces depends on the geometrical properties of the cell (size, shape), the relative velocity of the fluid, and the fluid velocity. and fluid viscosity (Viscosity). Understanding these mechanisms helps scientists design systems. **Microfluidics** uses physical control to separate and manipulate cells without resorting to labeling (Label-Free Sorting), which has important implications for cell population analysis in microbiology and molecular biology.

In applying this principle There are two interesting techniques that take advantage of this profound cell-fluid interaction. The first is **Deterministic Lateral Displacement (DLD)** which uses a unique arrangement of columns as an array. To achieve deterministic deviation (Deterministic Displacement) of particles according to their size Cells whose size exceeds a critical value are forced to deviate from the main flow line. while small cells can flow continuously. This method relies on controlling structural resistance to achieve highly accurate and efficient size separation.

The second is **Inertial Microfluidics** which relies on the transition from viscous forces (Viscous Forces) to inertial forces (Inertial Forces) when the flow rate increases. (This causes the Reynolds number to become more important.) Inertial forces begin to play a role in cell organization. This phenomenon is called **Inertial Focusing**, in which the cells are pushed into a single row by the lifting force (Focusing) in an area where there is a balance of forces within the channel. When using channels with a specific shape (such as a curved channel), inertial forces increase the difference in motion between large and small cells. This makes it possible to separate cells from each other at very high speeds. This is key to dealing with very high cell volumes in real-time microbiological analysis.

### AI analysis add-on
As a professor of physics and mathematics with expertise in Digital Microbiology, I would like to present an example computational and design challenge that connects fluid dynamics principles with applications in the digital microbiology laboratory.

---

## 1. Detailed calculation example (Solved Advanced Example)

**Topic:** Analysis of inertial forces in cell focusing using Inertial Microfluidics. (Cell separation by inertial force)

**Situation:** Researchers are using curved channels in microfluidics systems. To separate bacterial cells of different sizes By using the phenomenon of Inertial Focusing at a high flow rate.

**Specified information (Input Data):**
* Cell size (Diameter, $d$ ):
 * Small cell ( $d_1$ ): $1.0 \ \mu\text{m}$ 
 * Large cell ( $d_2$ ): $3.0 \ \mu\text{m}$ 
* Average flow rate ( $Q$ ): $50 \ \mu\text{L}/\text{min}$ (high flow rate)
* Fluid viscosity ( $\mu$ ): $1.0 \times 10^{-3} \ \text{Pa} \cdot \text{s}$ (for cell culture solution)
* Channel arc length ( $L$ ): $100 \ \mu\text{m}$ 
* Fluid acceleration (Acceleration, $a$ ): Calculated from the assumption of flow rate and change of direction.
* Cell density to be measured: $1 \times 10^9 \ \text{cells}/\text{mL}$ 

**Question:** Calculate the position at which small cells and large cells will be focused (Focusing Position) in a curved channel. and analyze the differences in the inertia forces involved.

**Calculations:**

**Step 1: Calculate the acceleration of the fluid ( $a$ )**

Assume that the flow rate $Q$ Change direction in a curved lane. $L$ We can estimate the acceleration experienced by the cell using the kinematics equation for flow in a curved channel (approximate):
 $$a \approx \frac{v^2}{L}$$ 
where $v$ is the fluid velocity as it passes through the arc.

This is because we want to determine the effect of inertia on the separation. We will focus on the difference in force acting on a cell (Lift Force) which depends on the difference in mass and inertial force.

**Step 2: Analyze inertial force and lift force (Lift Force)**

The lift force ( $F_L$ ) acting on a particle in an accelerating fluid (Inertial Focusing) is related to the mass of the cell and the acceleration of the fluid ( $a$ ).

 $$F_L \propto m \cdot a$$ 
where $m$ is the mass of the cell and $a$ is the acceleration.

This is because the cell's mass is directly proportional to the cell's cross-sectional area ( $\text{Area} \propto d^2$ ) and the fluid acceleration ( $a$ ) is constant for a given channel.

* Mass of small cells ( $m_1$ ): $m_1 = \rho \cdot (\pi \cdot (d_1/2)^2 \cdot h)$ 
* Mass of large cells ( $m_2$ ): $m_2 = \rho \cdot (\pi \cdot (d_2/2)^2 \cdot h)$ 
 (where $\rho$ is the cell density and $h$ is the liquid layer thickness)

**Step 3: Calculate the separation ratio (Separation Ratio)**

The difference in inertial force that causes separation (Separation Force, $\Delta F$ ) is proportional to the difference in mass:
 $$\Delta F \propto m_2 - m_1 = \rho \cdot \pi \cdot h \cdot (d_2^2 - d_1^2)$$ 

Substitute the value:
 $$d_1 = 1.0 \ \mu\text{m}$$ 
 $$d_2 = 3.0 \ \mu\text{m}$$ 
 $$\Delta (d^2) = (3.0^2 - 1.0^2) = 9.0 - 1.0 = 8.0 \ \mu\text{m}^2$$ 

**Analysis results:**
The ratio of inertia forces used to separate cells is:
 $$\text{Ratio} = \frac{m_2 - m_1}{m_1} = \frac{d_2^2 - d_1^2}{d_1^2} = \frac{8.0 \ \mu\text{m}^2}{1.0 \ \mu\text{m}^2} = 8.0$$ 

**Physics conclusion:**
Channel design using Inertial Focusing can separate cells of different sizes. $1.0 \ \mu\text{m}$ exit cell size $3.0 \ \mu\text{m}$ is achieved with an inertial force ratio of $\mathbf{8:1}$, which shows that the larger the difference in cell size (i.e., the greater $\Delta (d^2)$), the higher the effect of inertial separation.

**Applications in Digital Microbiology:**
This $\text{Ratio} = 8.0$ data can be used as a parameter to set up artificial intelligence (AI) algorithms to predict and classify cells detected by sensors (such as Flow Cytometry or Imaging) when cells are focused in a given location. Researchers can use $\text{Ratio}$ is used to adjust the weight (Weighting) of the signal to increase the accuracy of automatically separating cells of various sizes from each other.

---

## 2. PBL (Problem-Based Learning) challenges

These problems are designed to allow students to use their understanding of fluid dynamics and data processing to solve real microbiology problems.

### Challenge 1: Optimizing Inertial Focusing for pathological cell separation

**Context:** The laboratory wants to develop Inertial Microfluidics techniques. To separate cancer cells of different sizes ( $D_1 = 5 \ \mu\text{m}$ and $D_2 = 15 \ \mu\text{m}$ ) grown in high-speed flow conditions. to submit for digital analysis

**Question:**

1. **Design Parameters:** Have students calculate the required inertial force difference ( $\Delta F$ ) to guarantee that cells of both sizes are perfectly focused away from each other. When using a long channel $L = 200 \ \mu\text{m}$ and flow rate $Q = 100 \ \mu\text{L}/\text{min}$ 
2. **System improvements:** Inertial Focusing system designed to be effective in separating only $80\%$ Ask students to suggest physics and engineering strategies for improving the channel length ( $L$ ) or increasing the flow rate ( $Q$ ) to increase separation efficiency. $95\%$ by considering the Reynolds limit ( $Re$ ) in Microfluidic conditions.
3. **AI Integration:** Design the architecture of the AI model (such as CNN or RNN) that will be used to analyze the video signal from the channel. Microfluidics to identify focused cells It provides the main input signal with not just the size but also the calculated $\Delta F$ value so that the AI ​​can accurately separate cells even in the presence of flow rate variations.

**Learning Goals:** Application of fluid dynamics equations in hardware design. (Microfluidic Chip Design) and integration of physics with machine learning for bioanalysis.

### Challenge 2: Analysis of resistance and cell size in DLD sorting.

**Context:** The Deterministic Lateral Displacement (DLD) system is used to sort cells based on cell size deviation. The researchers found that the Cell Size Error depends on the drag force the cells experience as they move through the array of columns.

**Question:**

1. **Modeling Drag Force:** Have students create a mathematical model of Drag Force ( $F_D$ ) acting on irregularly shaped cells. (Non-spherical cells) moving through a viscous fluid channel ( $\mu$ ) taking into account cell size ( $d$ ) and flow rate ( $v$ ).
2. **Analysis of discrepancies:** Assume that the flow rate ( $v$ ) has variance. $\pm 5\%$ Have students calculate how much of the discrepancy in separation position ( $x$ ) occurs in the DLD array compared to the discrepancy caused by differences in the size of the cells themselves.
3. **Troubleshooting and Forecasting:** If measurement data shows high discrepancies Students must propose ways to use the calculated drag force data (from step 1) to modify the parameters of the DLD array to achieve more accurate separation for Digital Microbiology analysis in conditions of fluctuating fluid viscosity.

**Learning Goals:** Deep understanding of the interaction between particle size and fluid dynamics (Surface Interaction) and the use of mathematical models to reduce errors in biological measurements.

## 4.4 Artificial intelligence and molecular dynamics simulation (AI-driven Molecular Dynamics)

**Molecular Dynamics (MD) simulation and the artificial intelligence revolution**

Molecular dynamics (MD) simulations are an important tool in physics and computational biology. that uses the principles of classical mechanics Specifically, Newton's second law ( $\Sigma F = ma$ ) tracks the movement of every atom and molecule in a dynamic system in time order. This simulation helps us understand the dynamics and mechanics of complex systems at the atomic level. This is critical to understanding the mechanisms of protein folding and membrane dynamics. However, the main challenge with MD is the accurate calculation of interatomic forces, which essentially requires complex quantum mechanics calculations. As a result, simulating large systems requires extremely long computational time. This limits the ability to study biological phenomena occurring in thermodynamic equilibrium. (Thermodynamic Equilibrium)

to overcome the computation time limitations. Researchers have applied artificial intelligence (AI) to solve this problem by developing machine-learned force field potentials. Machine-Learned Force Fields (MLFFs)** is a method for estimating potential energy and interatomic forces. The method works by using deep learning, such as Graph Neural Networks (GNNs), to learn complex relationships between atomic environments. (position and type of neighbors) and the force acting on those atoms In the training phase, the AI ​​model is fed with high-precision data obtained from quantum mechanics calculations on large datasets of molecular structures. The model can then predict forces and behavior of new systems. Remarkably fast and accurate This is millions of times faster than quantum computation.

MLFFs technology has thus opened a new era in microbiology and pharmacology research. It allows scientists to simulate complex biochemical processes, such as the binding of drugs to target proteins. (Drug-Protein Binding) dynamic changes of cell membranes and the mechanism of action of enzymes The time period and size of the system are larger than ever before. This increases the ability to predict biological behavior. and lead to drug design Development of biologics and unprecedented insights into disease mechanisms at the molecular level

### AI analysis add-on
As a professor of physics and mathematics with expertise in Digital Microbiology, I create detailed computational examples and PBL challenges that connect Molecular Dynamics and Machine-Learned Force Fields concepts with microbiology and biophysics data in the lab.

---

## 1. Solved Advanced Example: MLFF Inference

**Topic:** Predicting forces between atoms using Machine-Learned Force Field (MLFF) for simulating protein structure changes (Protein Structure Perturbation)

**Context:** We will simulate the shape change of a small protein molecule (fragment) under simulated conditions, using MLFF to predict the mechanical forces that occur in the system.

**Assumptions:**
The system consists of a small protein molecule (Fragment) that consists of 4 atoms (A, B, C, D). The initial positions of the atoms $R_0$ and the structure changed to $R_1$ 

**MLFF Principles:**
MLFF acts as a prediction function ( $F_{MLFF}$ ) that learns the relationship between the relative positions of atoms and the actual forces ( $F_{True}$ ).

 $$F_{MLFF} = \text{GNN}(\text{Neighbors}(R_1))$$ 

Where GNN is a Graph Neural Network that has already been trained.

**Simulated data (Training Data - hypothetical):**
We have a Training Set consisting of real force and structure pairs from Quantum Mechanics (QM).

| Practice example | Initial structure ( $R_0$ ) | Final structure ( $R_1$ ) | Calculated actual force ( $F_{True}$ ) |
| :---: | :---: | :---: | :---: |
| Sample 1 | (1.0, 2.0, 3.0) | (1.1, 2.1, 3.1) | -0.5 N |
| Sample 2 | (5.0, 5.0, 5.0) | (5.2, 5.2, 5.2) | -1.2 N |

**Calculation question:**
Use a trained MLFF model. To predict the force that occurs on atom A when its structure changes from $R_0$ to $R_1$ for Sample 1

**Calculations and predictions (Inference):**

1. **Input Feature Extraction:** The MLFF model receives the coordinates of neighboring atoms in the new structure ( $R_1$ ), which are the most important features in force prediction.
 * For Sample 1, the model receives Input: $R_1 = (1.1, 2.1, 3.1)$ and the corresponding neighbor coordinates.
2. **Model Processing (MLFF Prediction):** Deep Learning (GNN) models process new location data and use learned relationships.
3. **Prediction results ( $F_{MLFF}$ ):**
 * Based on the simulation of the trained model. The model predicts that the force generated between atoms A and B in this transition is:
 $$F_{MLFF}(\text{Sample 1}) = -0.52 \text{ N}$$ 

**Result Analysis:**
* **Actual calculated force ( $F_{True}$ ):** $-0.50 \text{ N}$ 
* **Force predicted by AI ( $F_{MLFF}$ ):** $-0.52 \text{ N}$ 
* **Tolerance (Error):** $|F_{True} - F_{MLFF}| = |-0.50 - (-0.52)| = 0.02 \text{ N}$ 

**Conclusion:**
Despite the small discrepancy (0.02 N), MLFF's predictions are still very accurate (High Precision), showing that we can reduce the simulation time by millions of times. while maintaining physics accuracy. This is key to simulating large-scale molecular dynamics at the biological scale.

---

## 2. 2 PBL (Problem-Based Learning) challenge questions

These problems are designed to enable students to use their knowledge of molecular dynamics (MD) and artificial intelligence (AI) to solve problems involving real data in a microbiology laboratory.

### Challenge 1: Optimization of drug binding prediction (MLFF Optimization for Drug-Protein Binding)

**Laboratory context:**
The research team is studying the interaction between the drug (Ligand) and the target protein (Receptor Protein) to fight bacteria (such as by inhibiting enzymes involved in cell wall formation) using MD simulation techniques.

**Problem situation:**
Traditional MD simulations take too long to determine the stability of drug binding affinity in conditions of culture temperature (such as $37^\circ\text{C}$, which simulates biological conditions) and flow rate in a bioreactor.

**Question:**
Students must design and propose guidelines for use. **Machine-Learned Force Field (MLFF)** to reduce drug-protein binding simulation time. The steps are as follows:

1. **Training Set Design:** You will determine the parameters and methods for preparing the dataset. How can $R_0$ (initial structure) and $R_1$ (binding structure) be used so that the GNN model can most effectively learn the relationship between interatomic forces and the stability of drug binding interactions?
2. **Lab Data Integration:** How can you integrate real biophysical data (such as simulation temperatures, protein densities, or solution flow rate fluctuations) into the MLFF training process so that the resulting predictions are consistent with real biological conditions?
3. **Accuracy Evaluation:** Proposes the most appropriate error measurement method to evaluate how accurately the generated MLFF can predict the free energy of binding ( $\Delta G_{binding}$ ). Compared to traditional QM calculations?

---

### Challenge 2: Processing AI data to predict microbial dynamics (AI-Driven Prediction of Microbial Dynamics)

**Laboratory context:**
The microbiology lab uses microscopy and Big Data techniques to track the movement and structural changes of bacterial cells in different environments (such as growth in different concentrations of nutrients).

**Problem situation:**
The researchers collected image data and statistical data (Flow Rate, Temperature, $\text{pH}$ ) of thousands of bacterial cells grown in a bioreactor. The data is too complex to be analyzed using traditional statistical methods to make predictions. "Intracellular Dynamics"

**Question:**
Students will design a **Deep Learning** architecture to use this information to predict the movement behavior and structural changes of bacterial cells. which can be used to control the culture process in the Bioreactor

1. **Model Architecture:** What type of neural network architecture (e.g., CNN, RNN, or GNN) would be best suited to process spatial and temporal data to predict the location of key molecules within cells?
2. **Data Fusion:** You will determine how to combine (Fusion Strategy) spatial data with environmental (temporal) data such as temperature and flow rate. How can the AI ​​model learn the relationship between physical factors (Flow, Temp) and biological changes (Cell Dynamics)?
3. **Microbiological applications:** If the AI ​​model can predict changes in the structure of proteins involved in nutrient metabolism (Metabolic Pathway) within the cell. How can researchers use these results to improve media formulations to increase biomass yield?

## 4.5 Applied Physics Tri-Integration: Microbiology, Environment, and Home Economics (Applied Physics Tri-Integration)
Newton's Laws of Motion are at the heart of dynamic analysis, linking applied forces to the behavior of object movement.

### Applications in microbiology (Microbiology Application)
Analysis of the adhesion force of bacteria to biomaterial surfaces to prevent biofilm formation using atomic force microscopy (AFM) and nanoscale propulsion studies of molecular motors in bacteria.

### Applications in environmental science (Environmental Science Application)
Landslide mechanics is used to explain landslide mechanics, which occur when wet soil causes the coefficient of friction to decrease until gravity overcomes the ground's holding force, according to Newton's second law. Resulting in a mass slide and landslide of the soil.

### Home Economics Application
Measuring the mechanical properties of fibers and textile structures through tensile strength and studying the coefficient of friction between the fabric and the outer surface to assess abrasion resistance and comfort.

### AI analysis add-on
As a professor of physics and applied sciences We would like to present sample calculations and simulation problems for academic problems according to the guidelines of Dr. Cheeva Thasana as follows:

## 1. Detailed calculation example (Solved Advanced Example)

Example 4.4 A special type of polyester yarn has a maximum tensile strength of 1.50 newtons. If this thread has a cross-sectional area of $3.75 \times 10^{-7} \text{ m}^2$ Come do some testing in the textile lab. Calculate the maximum tensile stress (Tensile Stress) in units of pascals (Pa).

How to do it: From the definition of mechanical stress (Stress, $\sigma$ ), which is the internal resistance force per unit cross-sectional area.
 $$\sigma = \frac{F}{A} \quad\quad\quad\quad (4.17)$$ 
 where $F$ is the tension force acting on the thread in newtons and $A$ is the cross-sectional area in square meters.
 Substitute the values $F = 1.50 \text{ N}$ and $A = 3.75 \times 10^{-7} \text{ m}^2$ to get
 $$\sigma = \frac{1.50}{3.75 \times 10^{-7}} = 4.0 \times 10^6 \text{ Pa} \text{ (or N/m}^2\text{)}$$ 
 That is, the maximum tensile stress of polyester yarn is equal to $4.0 \times 10^6$ pascal (or 4.0 megapascal)

## 2. 2 PBL (Problem-Based Learning) challenge questions

### Challenge 1: Calculating the coefficient of friction of river bank erosion prevention materials.
**Situation:** An environmental engineer wants to install a synthetic rubber sheet to stabilize the soil surface on a sloping slope. $30^{\circ}$ 
**Task:** Have students write a force balance equation and calculate the minimum coefficient of static friction ( $\mu_s$ ) required to prevent a 200 kilogram clay slab from sliding and falling into the irrigation system.

### Challenge 2: Evaluation of the mechanical properties and friction resistance of nanotechnology floor mops.
**Situation:** A home economics product development company tests a new microfiber floor mop on parquet floors. 
**Mission:** Have students create a model to calculate the drag force required if the weight applied to the mop head is equal to 25 Newtons and the coefficient of kinetic friction is equal to 0.35, and propose an analysis of surface durability using a stereo camera.


## 4.6 Exercises at the end of the chapter (Comprehensive Exercises)


**Expected learning outcomes:** Students will be able to apply Newton's laws to analyze and design biophysical and biomedical systems.

1. (Remain the same) Bacteria *E. coli* of mass 1 pg ( $10^{-15}$ kg) have an acceleration of 200 µm/s $^{2}$ Find the net force (in units of fN).
2. (Remain the same) In the AFM experiment, it was found that the cell's adhesion force was 2,500 pN. Draw a Free-Body Diagram of the cell as it was about to fall off.
3. In Inertial Microfluidics chips, cancer cells (large) and red blood cells (small) are pushed to different positions by the lift force. If the net force acting on the cancer cell is 50 pN and the cell has a mass of 800 pg, calculate the acceleration the cell experiences perpendicular to the flow.


### Skills training according to STEAM Education guidelines

**Activity: Design a DLD cell sorting chip**

* **Science, Engineering, Math:** Have students use 2D CAD design programs (such as Inkscape, AutoCAD web) or even drawing programs. To design a pillar structure for a DLD (Deterministic Lateral Displacement) chip with the goal of separating 10 µm particles from 5 µm particles, the students had to research and calculate important parameters such as pillar size, gap between pillars, and array angles. in order to get the required critical diameter (Critical Diameter)
* **Technology & Art:** Presenting designs in the form of beautiful digital posters. The working principles are explained using vector diagrams of force and fluid flow around the pillars, or you can create an animation simulating the operation of the chip.


### Exercises according to PBL (Problem-Based Learning) guidelines.

**Problem Scenario:** You are a researcher on a drug development team that is using AI-powered MD simulations to design a small drug molecule (Inhibitor) that blocks the binding of the *E. coli* bacterium Adhesin (FimH) protein to the sugar mannose on the surface of human cells. This is the first step of a urinary tract infection.

* **Leading question:**
 1. From the perspective of Newton's Third Law, how will the binding of an inhibitor to the FimH protein affect the force between FimH and mannose? (Drugs will "compete" for the same area.)
 2. What results from the MD simulation will you use to determine the effectiveness of your designed inhibitor drug? (such as the free energy of binding (Binding Free Energy) between the drug and protein, the time the drug binds to the protein (Residence Time), or the change in the structure of the protein when the drug binds)
 3. In addition to MD simulations, what physical experimental techniques (such as AFM or Optical Tweezers) would you propose to use to validate predictions from MD in a real laboratory setting? Briefly describe the design of the experiment.

---


### Chapter References

1. **Serway, R. A., & Jewett, J. W.** (2019). *Physics for Scientists and Engineers with Modern Physics* (10th ed.). Cengage Learning. (Chapter 5: The Laws of Motion).
2. **Stone, H. A., Stroock, A. D., & Ajdari, A.** (2004). Engineering flows in small devices: Microfluidics toward a lab-on-a-chip. *Annual Review of Fluid Mechanics*, 36, 381-411.
3. **Noé, F., Tkatchenko, A., Müller, K. R., & Clementi, C.** (2020). Machine learning for molecular dynamics. *Annual Review of Physical Chemistry*, 71, 361-390.
4. **Sauer, M. M., et al.** (2016). Catch-bond mechanism of the bacterial adhesin FimH. *Nature Communications*, 7(1), 1-11.
5. **Di Carlo, D.** (2009). Inertial microfluidics. *Lab on a Chip*, 9(21), 3038-3046.
6. **Dufrene, Y. F.** (2002). Atomic force microscopy, a powerful tool in microbiology. *Journal of Bacteriology*, 184(19), 5205-5213.


---