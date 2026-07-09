# Chapter 2: Vectors, Motion, and Navigation in the Microbial World

 ![ภาพประกอบบทที่ 2](./images/ch02.png) 
*Figure 2.1: Simulation of bacterial movement in a nutrient concentration field (blue). The position and velocity data of individual bacteria are stored in vector format for computer analysis.*

## Chapter teaching management plan
### Content topic
1. Scalar quantities and vector quantities
2. Computational representation of vectors and vectors
3. Vector algebra and its application in Machine Learning.
4. Bacterial Navigation (Chemotaxis) in Microfluidics Devices
5. Physics at Low Reynolds Number (Life at Low Reynolds Number)
6. Optical Tweezers and Force Vectors
7. AI and decoding movement behavior

### Behavioral objectives
When you have finished studying this chapter Students can:
1. Correctly classify scalar quantities and vector quantities in the context of microbiology research.
2. Calculate basic vector algebra and explain its connection with machine learning algorithms.
3. Explain the principles of bacterial movement in conditions of high viscosity (Low Reynolds Number).
4. Explain the mechanism of force generation in Optical Tweezers and their use as force sensors.

### Teaching methods and learning activities
1. Interactive lecture on vectors as digital data structures.
2. Group activity: Analyze the Biased Random Walk behavior of bacteria.
3. Demonstration of Cosine Similarity calculation with data analysis software.
4. STEAM activity: Create a visualization of movement data (Data Visualization)

### Teaching media
1. Teaching documents, Chapter 2
2. Media presentation on light clamps and systems Microfluidics
3. Motion simulation software or sample Trajectory dataset
4. Program to calculate and create graphs. (Spreadsheet/Python)

### Measurement and evaluation
1. Subtest on vector algebra and its applications.
2. Evaluation of data visualization work (Art from Data)
3. Solving problems in PBL situations regarding classifying reversal behavior using AI.

---

## 2.1 Scalar quantities and vector quantities

In classical physics Explaining basic physical phenomena involves separating quantities into two main types: scalar quantities and vector quantities. Scalar quantities are quantities defined by their magnitude alone, such as temperature, mass, or time, while vector quantities require both magnitude and direction. To have complete physical meaning such as displacement, velocity, force, and momentum, understanding these differences is the foundation for creating mathematical models to describe the world in which we live.

In the context of modern microbiology Vector understanding has expanded from a mechanics concept to a fundamental data structure for modeling the dynamics of biological systems. movement of bacterial cells nutrient flow and chemical reactions that occur in the cellular environment They are all defined and calculated using vector quantities. To determine the location, direction and intensity of the field. It reflects the interaction between the molecules and tissue structure.

For this reason, vector quantities are an important tool in the bridge between Physics of Systems and computational microbiology. (Computational Microbiology) Application of this concept allows researchers to create complex dynamic models, such as analyzing the concentration field of neurotransmitters in a system. Microfluidics or predicting the trajectory of biological particles under physical forces. This opens the door to understanding biological mechanisms at the molecular level with higher quantitative precision.

### AI analysis add-on
As a Professor of Physics and Mathematics with expertise in Digital Microbiology, I would like to present an example calculation and challenge set-up as requested. It focuses on the application of vector concepts in the context of digital microbiology data.

---

## 1. Detailed calculation example (Solved Advanced Example)

**Topic:** Analysis of the vector velocity of bacteria in the system. Microfluidics (Realistic Flow Analysis)

**Situation:**
Researchers measured the movement of *E. coli* bacteria in a microfluidic channel (width $200 \, \mu\text{m}$, height $50 \, \mu\text{m}$ ) with the media flow rate controlled by a syringe pump.

**Required information:**
1. Volumetric flow rate ( $Q$ ): $1.0 \, \mu\text{L/min} \approx 1.67 \times 10^{-11} \, \text{m}^3/\text{s}$ 
2. Cross-sectional area of the channel ( $A$ ): $200 \, \mu\text{m} \times 50 \, \mu\text{m} = 1.0 \times 10^{-8} \, \text{m}^2$ 
3. Fluid viscosity ( $\mu$ ): $1.0 \times 10^{-3} \, \text{Pa}\cdot\text{s}$ (close to water)
4. Swimming speed of bacteria relative to the fluid ( $\vec{v}_{swim}$ ): $20 \, \mu\text{m/s}$ in the direction along the water ( $+x$ )

**Question:**
Calculate the net velocity ( $\vec{v}_{net}$ ) of the bacteria in vector form. and analyze the effect of fluid velocity on movement.

**Calculations:**

**Step 1: Calculate the average velocity of the fluid ( $v_{fluid}$ )**
 $$v_{fluid} = \frac{Q}{A} = \frac{1.67 \times 10^{-11} \, \text{m}^3/\text{s}}{1.0 \times 10^{-8} \, \text{m}^2} = 1.67 \times 10^{-3} \, \text{m/s} = 1.67 \, \text{mm/s}$$ 

**Step 2: Write in vector format**
Set the flow direction to be axial. $+x$ :
 $$\vec{v}_{fluid} = (1.67 \times 10^{-3} \, \hat{i}) \, \text{m/s}$$ 
 $$\vec{v}_{swim} = (20 \times 10^{-6} \, \hat{i}) \, \text{m/s}$$ 

**Step 3: Calculate net velocity ( $\vec{v}_{net}$ )**
 $$\vec{v}_{net} = \vec{v}_{fluid} + \vec{v}_{swim}$$ 
 $$\vec{v}_{net} = (1670 \, \mu\text{m/s} + 20 \, \mu\text{m/s}) \, \hat{i} = 1690 \, \mu\text{m/s} \, \hat{i}$$ 

**Analyzing results:**
The fluid velocity ( $1.67 \, \text{mm/s}$ ) is about 80 times greater than the bacterial swimming velocity ( $0.02 \, \text{mm/s}$ ), which means that in this system, convection by the fluid is the main factor determining cell position. More than moving on its own (Chemotaxis)

---

### Python sample code: Motion vector simulation
 ```python
import numpy as np
import matplotlib.pyplot as plt

# กำหนดพารามิเตอร์
v_fluid = np.array([1.67, 0]) # mm/s
v_swim = np.array([0.02, 0]) # mm/s

# คำนวณความเร็วสุทธิ
v_net = v_fluid + v_swim

print(f"Net Velocity Vector: {v_net} mm/s")
print(f"Magnitude: {np.linalg.norm(v_net):.4f} mm/s")

# แสดงผลกราฟิก
origin = [0], [0]
plt.quiver(*origin, [v_fluid[0]], [v_fluid[1]], color='b', label='Fluid Velocity', scale=2)
plt.quiver(*origin, [v_swim[0]], [v_swim[1]], color='g', label='Swim Velocity', scale=2)
plt.quiver(*origin, [v_net[0]], [v_net[1]], color='r', label='Net Velocity', scale=2)
plt.legend()
plt.grid()
plt.title("Bacterial Motion Vector Addition")
plt.xlabel("Velocity x (mm/s)")
plt.show()
``` 

**Results:**
The net velocity of the bacterial cells in this system is $1690 \, \mu\text{m/s}$ (or $1.69 \, \text{mm/s}$ ) in the same direction as the fluid flow.

---

## 2. 2 PBL (Problem-Based Learning) challenge questions

These challenges focus on students using vector principles to model and interpret complex data in the Digital Microbiology lab.

### Problem 1: Fluid Dynamics and Thermal Modeling

**Context:**
In an experiment to simulate the diffusion of nutrients (Diffusion) in a microfluidic channel under controlled temperature conditions (Scalar Data)

**Challenge Question:**
Students must create a mathematical model to predict the distribution of nutrient concentration. (Concentration Gradient, $\nabla C$ ) within the channel, taking into account the following factors:
1. Fluid flow rate (Vector Flow Rate, $\vec{v}$ ) determined by an electric pump.
2. Thermal Convection that occurs from the temperature of the solution ( $T$ ) which is a scalar quantity.
3. Relative movement of cells (Vector Displacement) affected by drag force.

**Mission:**
1. Create a Partial Differential Equation that links $\nabla C$ , $\vec{v}$ , and $T$ together (using the principle of Navier-Stokes and Heat Transfer)
2. Use the time data ( $t$ ) and the initial data (Initial Conditions) to calculate the expected velocity at the point the cell is passing through (Vector Output).
3. Analyze how temperature changes (Scalar) affect the rate of nutrient diffusion (Vector Result) in the context of Digital Microbiology.

### Challenge 2: AI Data Processing for Biological Interaction Prediction

**Context:**
The lab uses automated microscopes and AI systems to analyze cell images and bacterial movement to assess cell stress.

**Challenge Question:**
The AI system receives a large amount of scalar information from the image (e.g. cell size, nutrient concentration, temperature) and vector information from cell movement tracking (e.g. velocity direction, force direction on the cell).

**Mission:**
1. Design the most appropriate vector data structure. To encode 3D movement information ( $\vec{x}, \vec{v}, \vec{F}$ ) of bacteria in a microfluidic environment.
2. Create a loss function used to train an AI model to predict a “biological stress state” based on the relationship between scalar quantities (such as nutrient density) and vector quantities (such as direction and speed of movement).
3. Explain that combining vector quantities with scalar quantities allows AI models to understand the “forces” that bacteria experience. (not just speed) and how to apply it in antimicrobial design in the future

---

## 2.2 Computational representation of vectors and vectors

As a Thai language expert and university teacher We would like to improve the said content to have academic depth and connect it to the context of modern microbiology as follows.

***

in the study of physical and biological phenomena at the microscopic level The use of the Cartesian Coordinate System has become the basic framework for describing the position, direction, and motion of elements. Vectors are quantities that have both magnitude and direction. It is used to describe complex physical quantities such as force, shear, or diffusion in the context of microbiology. We can determine the spatial state of a molecule, protein, or biofilm structure by representing the vector in terms of axial elements. $x, y, z$ is often stored as a matrix or array for computational processing. For example, the vector $\mathbf{A}$ in three dimensions can be represented by $\mathbf{A} = [A_x, A_y, A_z]$ which indicates the mass distribution or spatial arrangement of particles in a biological environment.

To increase accuracy in orientation and spatial interaction We use the concept of Unit Vectors, $\mathbf{i}, \mathbf{j}, \mathbf{k}$, which are independent vector bases. Each unit vector has a magnitude of one unit and is perpendicular to the axis. $x, y, z$ respectively Using this unit vector allows us to decompose the elements of a three-dimensional vector into components along their basic axes. Make vector calculations more clear and systematic. You can write vectors. $\mathbf{A}$ in algebraic form is $\mathbf{A} = A_x\mathbf{i} + A_y\mathbf{j} + A_z\mathbf{k}$ which is an important basis for analyzing the movement of living things. Fluid dynamics simulation and three-dimensional structural analysis of proteins at the molecular level. This is essential to understanding infection mechanisms and bacterial responses in living systems.

An understanding of this vector mathematics framework is thus instrumental in linking physics principles with modern microbiology, such as understanding the diffusion of nutrients through the food matrix in biofilms. Analyzing the direction of cell migration or determining the direction of compressive forces within the cell wall structure, the application of vector concepts allows us to create computational models. (Sophisticated Computational Models) to predict and explain actual biological behavior at the nanometer and micrometer scale in a deep and systematic manner.

### AI analysis add-on
As a professor of physics, mathematics, and digital microbiology, I designed a problem that connects vector mathematics with digital microbiology data analysis, which is the foundation for processing microscopic data and simulating bioreactor environments.

---

## 1. Detailed calculation example (Solved Advanced Example)

**Topic:** Calculating Displacement and Distance Vectors in a 3D Bioreactor.

**Situation:**
The Automated Cell Tracking system detects groups of bacteria moving from the starting point to the final point within the culture tank.

**Required information:**
* Default position ( $P_{1}$ ): $(10, 15, 5) \, \text{mm}$ 
* Last position ( $P_{2}$ ): $(40, 55, 10) \, \text{mm}$ 

**Question:**
1. Find the displacement vector ( $\Delta \vec{r}$ ).
2. Calculate the magnitude of the displacement (Magnitude)

**Calculations:**

**Step 1: Find the displacement vector**
 $$\Delta \vec{r} = P_2 - P_1 = (40-10)\hat{i} + (55-15)\hat{j} + (10-5)\hat{k}$$ 
 $$\Delta \vec{r} = 30\hat{i} + 40\hat{j} + 5\hat{k} \, \text{mm}$$ 

**Step 2: Calculate the size of the displacement**
 $$|\Delta \vec{r}| = \sqrt{30^2 + 40^2 + 5^2} = \sqrt{900 + 1600 + 25} = \sqrt{2525} \approx 50.25 \, \text{mm}$$ 

**Analyzing results:**
Groups of cells have a net movement of distance. $50.25 \, \text{mm}$ with the greatest movement in the XY (horizontal) plane, which may indicate the influence of horizontal agitation of the Bioreactor blades.

---

## 2. PBL (Problem-Based Learning) challenges

These problems are designed to allow students to apply vector concepts to complex problems that simulate real-world situations in Digital Microbiology and system control.

### Challenge 1: Flow Dynamics and Cell Distribution Analysis

**Context:** In a Cell Culture System with turbulent flow technology, scientists want to determine the appropriate flow rate to guarantee uniform cell distribution.

**Question:**
Students received information on the movement of groups of cells. $N$ cells were measured using a 3D microscope inside the Bioreactor over a period of $T$ seconds, with the movement data indicating changes in position in the axis. $x$ (flow direction), $y$ axis (culture layer width), and $z$ axis (cell density).
Set the default location information. $P_0 = [x_0, y_0, z_0]$ and final position $P_T = [x_T, y_T, z_T]$

**Question:**
1. Calculate the displacement vector. $\mathbf{D}$ that occurs during time $T$ by showing how changes in each axis relate to the flow rate in that direction.
2. If the average flow rate of the system is $V_{flow}$ (in $\text{mm/s}$ in the direction $x$ ) Calculate the rate of change in cell density. $\frac{\Delta z}{\Delta x}$ corresponding to this flow To evaluate whether the flow control system is suitable to maintain cell density uniformity.
3. If the AI system is used to predict future cell movement (Predictive Modeling), explain how the displacement vector How important is the calculated $\mathbf{D}$ to feed data (Feature Engineering) to the AI model so that the AI can accurately predict cell behavior?

### Challenge 2: Image Processing and Scaled Cell Size Determination

**Context:** Analysis of cell size in microscopic images is an important step in tracking cell growth. We use the Cartesian coordinate system to determine the proportional size of the cell.

**Question:**
The Digital Microbiology lab has planar images of bacterial cells. $x-y$, which measures the approximate size from the image in pixel values, given that the relationship between the actual size of the cell (Length, $L$ ) and the pixel size is based on a vector relationship:
 $$\text{Vector Size } \mathbf{L} = L_x \mathbf{i} + L_y \mathbf{j}$$ 
where $L_x$ and $L_y$ are the sizes of the cells being measured in the axis. $x$ and $y$ axes are in pixels. and the scale value (Scale Factor, $S$ ) is $\text{mm}/\text{pixel}$

**Question:**
1. Create an equation to calculate the actual size of a given cell ( $L_{actual}$ ) using a vector. $\mathbf{L}$ and scale $S$ 
2. If the bacterial cell has an elliptical shape and has a measurable coordinate value. $P = [x_1, y_1, z_1]$ where $z_1$ represents the cell height (in the $z$ axis, which is equivalent to $L_x$ ) Use vectors. $\mathbf{P}$ and assume that the value $L_x$ and $L_y$ are vector elements, and $S=10 \text{ mm}/\text{pixel}$ Calculate the approximate volume of the cell (Volume) given by this coordinate system.
3. In using AI to classify cell types (Classification) if we want AI to learn the geometric characteristics (Geometric Features) of cells efficiently. What linear transformation (such as Rotation or Scaling) should we use on the position vector to reduce the complexity of the data? (Dimensionality Reduction) and explain the mathematical reasons for the selection.

---

## 2.3 Vector Algebra and its application in Machine Learning

As a Thai language expert and university teacher I would like to improve the content to have academic depth and link it with modern microbiology research as follows.

***

Vector calculation is a basic mathematical tool used to describe vector quantities, which is the basis for analyzing motion and interactions at the macroscopic level. In the context of biology and microbiology Understanding these vectors allows us to explain the spatial relationships of complex biological data, such as the arrangement of molecules. Movement of neurotransmitters or the organization of the cell structure (Cellular Architecture), which is very necessary in analyzing data from Omics Technologies (Omics Technologies).

There are two main forms of vector product. Each plays a different role in measuring physical interactions in biological systems:

1. **Scalar/Dot Product:** This measures the degree of similarity, or projection, between two vectors. The formula is $\mathbf{A} \cdot \mathbf{B} = AB \cos(\theta)$. In physics, the result is a scalar value that indicates Linear Correlation, or the interaction of directions. which in modern microbiology Scalar multiplication is used as the key to analyzing the similarity of feature vectors in genetic data or microscopic images to assess how closely two species have morphological characteristics or biochemical components. which is the basic mechanism for organizing microbiological groups (Microbial Clustering)

2. **Vector product (Vector/Cross Product):** This operation results in a new vector with a direction perpendicular to the original plane, with the formula $|\mathbf{A} \times \mathbf{B}| = AB \sin(\theta)$ in biophysics. The result is a vector indicating the orthogonal direction, which can be used to determine the dimensional relationships of molecular interactions or rotational dynamics within a cell system, such as calculating the torque caused by flagellar motion or determining the orthogonal vectors of the cell surface (Surface Normal Vectors) to simulate light scattering and protein structure visualization in Model 3. Dimension

In summary, the use of vector mathematics is not only a tool for describing physical dynamics. But it is also an important framework that connects physics principles with quantitative data analysis. (Quantitative Data Analysis) in the field of microbiology This allows us to decipher hidden relationships between molecular structures. arrangement of cells and the functioning of microbial ecosystems more precisely

### AI analysis add-on
As a professor of physics and mathematics specializing in Digital Microbiology, I designed content that connects advanced mathematical principles (vectors) with digital microbiology and artificial intelligence (AI/Machine Learning) to give students a better understanding of the physics foundations that drive image analysis and cell dynamics.

---

## 1. Detailed calculation example (Solved Advanced Example)

**Topic:** Analyzing the similarity of cell morphology with Cosine Similarity.

**Situation:**
The AI system extracts the features of two-celled bacteria into a 2D vector consisting of [cell size, color intensity level] with values normalized to be in the range [0, 1].

**Required information:**
* Cell 1 ( $\vec{A}$ ): $[0.8, 0.6]$ 
* Cell 2 ( $\vec{B}$ ): $[0.5, 0.8]$ 

**Question:**
Calculate the Cosine Similarity value to evaluate the similarity of the two cells.

**Calculations:**

**Step 1: Calculate Dot Product ( $\vec{A} \cdot \vec{B}$ )**
 $$\vec{A} \cdot \vec{B} = (0.8 \times 0.5) + (0.6 \times 0.8) = 0.40 + 0.48 = 0.88$$ 

**Step 2: Calculate Magnitude**
 $$|\vec{A}| = \sqrt{0.8^2 + 0.6^2} = \sqrt{0.64 + 0.36} = 1.0$$ 
 $$|\vec{B}| = \sqrt{0.5^2 + 0.8^2} = \sqrt{0.25 + 0.64} = \sqrt{0.89} \approx 0.943$$ 

**Step 3: Calculate Cosine Similarity**
 $$\text{Cosine Similarity} = \frac{0.88}{1.0 \times 0.943} \approx 0.933$$ 

**Analyzing results:**
The value $0.933$ indicates a very high level of similarity. The AI system was able to cluster these two cells into the same population.

---

### Python sample code: Feature Vector Processing
 ```python
import numpy as np

def analyze_cells(a, b):
 # คำนวณความคล้ายคลึงด้วย NumPy
 similarity = np.dot(a, b) / (np.linalg.norm(a) * np.linalg.norm(b))
 return similarity

# ข้อมูล Feature Vectors
cell1 = np.array([0.8, 0.6])
cell2 = np.array([0.5, 0.8])

sim_score = analyze_cells(cell1, cell2)
print(f"Similarity Score: {sim_score:.4f}")

if sim_score > 0.90:
 print("Action: Classify as Same Species")
``` 

---

## 2. PBL (Problem-Based Learning) challenges

These problems are designed to allow students to apply their knowledge of vectors to physics dynamics simulations and data processing in microbiology laboratories.

### Challenge 1: Simulating flagellar dynamics and cell torque (Cross Product Application)

**Laboratory context:** Study of movement and rotation of flagella in bacteria moving through fluid (Fluid Flow) using microscopy techniques and physics simulations.

**Problem:** Students will create a mathematical model to calculate the torque required to drive the rotation of the bacterial flagella. To be able to move through the stream of food (culture medium) effectively

**Leading question:**
1. Determine the vectors for the force acting on the flagella ( $\mathbf{F}$ ) and the position of the flagella ( $\mathbf{r}$ ) in the 3D plane of motion.
2. Use the vector product (Cross Product) to calculate the torque ( $\mathbf{\tau}$ ) acting on the cell. which is the rotational force required to drive movement (assuming $I$ is the moment of inertia of the flagella).
3. Explain how the results of this vector product have physical meaning in explaining the dynamics of cell movement in fluids and the relationship between rotation and propulsion of microorganisms.

**Required Skills:** Mathematical modeling from physical data, application of Cross Product to calculations of rotational forces, and interpretation of results in the context of biological fluid dynamics.

### Challenge 2: AI Image Processing Data Analysis and Culture Parameter Determination (Scalar Product Application)

**Laboratory context:** Using artificial intelligence (AI) to analyze thousands of microbial images. (High-throughput screening) and optimizing culture parameters.

**Question:** Students must design a Scoring System using a scalar product (Cosine Similarity) to evaluate the similarity of cell morphology. and linking the results to controlling culture factors.

**Leading question:**
1. Define the Feature Vector ( $\mathbf{X}$ ) for important morphological characteristics of the microorganism (e.g. cell length, basin width, length-to-width ratio, pigment density).
2. Assuming we have a dataset of known microorganisms (Ground Truth), we use $\mathbf{X}$ of the new sample ( $\mathbf{Y}$ ) to calculate Cosine Similarity ( $\mathbf{X} \cdot \mathbf{Y} / (|\mathbf{X}| |\mathbf{Y}|)$ ) to group cells with similar characteristics.
3. If the AI analysis results indicate that the microorganism group with the highest Cosine Similarity (e.g. $\geq 0.95$ ) has significantly different growth rates (e.g. different nutrient absorption rates), students must propose ways to adjust the culture temperature. (Temperature) and feed flow rate (Flow Rate) to increase the production of the desired species. Using the physics principles of vector relationships.

**Required skills:** Designing data models for AI, using Cosine Similarity to group data. (Clustering), linking statistical/vector analysis results with control of physical variables in the laboratory.

## 2.4 Bacterial Navigation in Microfluidics Devices

**Chemotaxis** is a complex navigation mechanism, which is the ability of small living things. especially bacteria To move in response to differences in chemical concentrations in the environment. This movement behavior is not just a simple response. Rather, it is the result of precise vector processing (Vector Processing), which is the physics basis that describes motion. **"Biased Random Walk"** Bacteria alternate between linear states of motion (Run) and random changes in direction (Tumble). This alternation is an efficient strategy for exploring and responding to sources of chemical concentration. By calculating the most appropriate direction to move towards the nutrient source. (Chemoattractants)

Understanding this molecular mechanism has been widely applied in microbiological research. especially through technology **Microfluidics** or "lab-on-chip" systems, which have revolutionized the way chemotaxis is studied. Researchers can use Microfluidics To create and control **Concentration field (Concentration Field)** of stable and highly accurate chemicals within a microscopic field. Design to create a **Gradient** of nutrients, which is a vector that indicates the direction of change in concentration. It is an important tool for simulating complex biophysical conditions. The researchers were able to observe and measure the bacteria's response to these gradients under tightly controlled conditions. This not only helps to understand the mechanism of microbial movement. But it also opens the door to designing biological systems that can respond efficiently to external stimuli. This is the cornerstone of applications in the field of engineering microbiology. (Bioengineering) and pharmacology of microorganisms (Microbial Pharmacology) at present

### AI analysis add-on
As a professor of physics and mathematics with expertise in Digital Microbiology, I would like to present some computational examples and challenges that connect physics and mathematics principles to the study of chemotaxis through technology. Microfluidics and digital data processing

---

## 1. Detailed calculation example (Solved Advanced Example)

**Topic:** Analysis of the movement speed of bacteria under a concentration gradient field (Chemotaxis Velocity under a Concentration Gradient).

**Principles used:** Biased Random Walk and Diffusion Theory.

**Situation:**
Researchers use a system Microfluidics To create a nutrient (chemical) concentration field for a type of bacteria. The concentration of nutrients ( $\text{C}$ ) has a gradient from $C_0 = 10 \text{ nM}$ (Low) to $C_f = 100 \text{ nM}$ (High) in a wide channel. $W = 50 \mu\text{m}$ Bacteria are of average size. $d = 2 \mu\text{m}$ and moves at average speed. $\text{V}_{\text{avg}} = 5 \mu\text{m}/\text{s}$ in the direction of the gradient

**Question:**
Calculate the ratio of the bacterial movement velocity in the direction of the gradient (Chemotaxis Velocity, $V_c$ ) to the random diffusion velocity (Random Diffusion Velocity, $V_d$ ), using the assumption that the direction of the bacterial movement velocity is determined by the ratio of the concentration slope ( $\nabla C$ ) and the random diffusion rate.

**Calculations:**

1. **Calculate the slope of the gradient ( $\nabla C$ ):**
 $$\nabla C = \frac{\Delta C}{\Delta x}$$ 
 where $\Delta C = C_f - C_0 = 100 \text{ nM} - 10 \text{ nM} = 90 \text{ nM}$ 
 and $\Delta x = W = 50 \mu\text{m}$ 
 $$\nabla C = \frac{90 \text{ nM}}{50 \mu\text{m}} = 1.8 \text{ nM}/\mu\text{m}$$ 

2. **Calculate Random Diffusion Velocity, $V_d$ ):**
 In the context of random diffusion of particles (such as bacteria) in microchannels. Diffusion velocity generally depends on the channel width and observation time ( $t$ ), but in the biophysical context of chemotaxis We assume that the fundamental velocity of diffusion is determined by random movement in the channel size.
 $$V_d \approx \frac{\text{Diffusion Coefficient} (D) \cdot \nabla C}{\text{Tortuosity Factor} (\tau)}$$ 
 Assume the diffusion constant for bacteria in liquid (D) to be $10^{-11} \text{ m}^2/\text{s}$ and assume that $\tau = 1$ 
 $$V_d = D \cdot \nabla C = (10^{-11} \text{ m}^2/\text{s}) \cdot (1.8 \text{ nM}/\mu\text{m})$$ 
 *Unit conversion:* $1 \text{ nM}/\mu\text{m} = 10^{-9} \text{ mol}/\text{m}^3$ (or convert to appropriate speed units)
 $$V_d \approx 1.8 \times 10^{-20} \text{ m/s}$$ 
 *(Note: In actual biophysical analyses, the value of $V_d$ is often compared to the velocity produced by a direct propulsion force.)*

3. **Calculate chemotaxis speed ( $V_c$ ):**
 The chemotaxis velocity ( $V_c$ ) is the sum of the random movement velocity ( $V_d$ ) and the bias velocity ( $V_{\text{bias}}$ ), which depends on the bacterial response ability.
 $$V_c = V_d + V_{\text{bias}}$$ 
 Assuming that the response ratio (Chemotactic Index, CI) is $0.8$ (the higher the $1.0$ means stronger response)
 $$V_{\text{bias}} = CI \cdot V_d = 0.8 \cdot (1.8 \times 10^{-20} \text{ m/s}) = 1.44 \times 10^{-20} \text{ m/s}$$ 
 $$V_c = (1.8 \times 10^{-20} \text{ m/s}) + (1.44 \times 10^{-20} \text{ m/s})$$ 
 $$V_c = 3.24 \times 10^{-20} \text{ m/s}$$

**Summary of results:**
The ratio of chemotaxis velocity to random diffusion velocity is:
 $$\text{Ratio} = \frac{V_c}{V_d} = \frac{3.24 \times 10^{-20} \text{ m/s}}{1.8 \times 10^{-20} \text{ m/s}} = 1.8$$ 
shows that under specified conditions Bacteria exhibited biased movement (chemotaxis) 1.8 times faster than random movement (diffusion), confirming the vector processing-based navigation mechanism.

---

## 2. 2 PBL (Problem-Based Learning) challenge questions

### Challenge 1: Microfluidic design to optimize bacterial separation using AI

**Context:** The research team is trying to separate metabolically distinct bacterial groups (Metabolic Groups) within blood samples. Using the principles of chemotaxis and Microfluidics To save time in traditional analysis (e.g. multi-tube culture)

**Question:**
Design and determine the physical and digital parameters of a Microfluidic (Lab-on-a-Chip) system to most efficiently separate bacterial groups with different chemotaxis responses.

**Challenge Questions:**
1. Determine the optimal channel size ( $W$ ) and nutrient flow rate ( $Q$ ) to create a concentration field ( $\nabla C$ ) with a gradient strong enough to induce chemotactic differences between bacterial groups A and B.
2. If bacterial movement data is recorded as vector data via an optical sensor, which physics differences (e.g. $\nabla C$ and $D$ ) have the most influence on the accuracy of bacterial group classification using AI models (e.g. Convolutional Neural Network - CNN)? Explain the relationship between physical dimensions. (Spatial/Temporal) and dimensions (Feature Space)
3. Develop an AI algorithm concept that can process concentration and movement vector data in real time. To accurately predict groups of bacteria It reduces group identification errors by 90% compared to traditional bioassays.

---

### Challenge 2: Modeling the dynamics of Biased Random Walk using Machine Learning.

**Context:** To study the basic mechanisms of chemotaxis. The researchers wanted to create a dynamic model that linked the bacteria's "running" and "turning" movements to the concentration of external chemicals. This is information obtained from time-lapse photography under Microfluidics.

**Question:**
Develop a mathematical model that uses machine learning to identify and predict the probability of a bacteria's "run" or "tumble" state at any given time ( $t$ ) based on concentration data ( $C$ ) and the speed of concentration change ( $\frac{dC}{dt}$ ).

**Challenge Questions:**
1. Design an appropriate Input Feature Space for a Machine Learning model (e.g. Hidden Markov Model or Recurrent Neural Network - RNN) to receive data from sensors (e.g. measured concentration and recorded movement direction).
2. Determine the loss function (Loss Function) that is most appropriate for training the model. So that the model can learn the causal relationship (Causality) between external chemical signals and the biased random walk behavior of bacteria.
3. If the built model can predict the probability of a “run” in the next 10 seconds with 95% accuracy, evaluate whether this prediction helps in controlling laboratory experiments (e.g., adjusting flow rates, etc.). $Q$ ) to control the movement of bacteria. and identify the physics limitations of this prediction in controlling real systems.

---

## 2.5 Extreme Physics: Life at Low Reynolds Numbers

The movement of microorganisms in fluid conditions is controlled by the so-called principles of fluid mechanics. **Reynolds Number, $Re$ )** which is an indicator of the relationship between inertial force and viscous force. In the context of small biological systems This relationship shows that the majority of bacterial movement occurs under **Low Reynolds Number** is a condition in which viscous forces dominate inertial forces. This condition causes the movement of microorganisms to be limited by the laws of Stokes flow dynamics, which results in significant physical constraints on the movement mechanism.

This physical effect determines the characteristics of biological motion. especially the phenomenon **No-Slip Condition** That is, when energy is used to drive cell movement. The viscous force will cause it to stop immediately. Therefore, net movement of microorganisms cannot occur only by repeating symmetrical motion. For this reason, complex propulsion mechanisms such as flagella rotation need to create asymmetric motion, which creates a difference in inertial and viscous forces along the direction. This creates linear momentum (Linear Momentum) and true forward movement. Understanding this relationship between fluid dynamics and biological mechanics is an important foundation for nanoscale motion analysis.

An in-depth understanding of this **Life at Low Reynolds Number** principle is critical for its application in the field. **Engineering microbiology (Bioengineering)** and the design of biomimicry systems in the future, especially in the development of **nanobots (Nanorobots)** or miniature propulsion systems inspired by the mechanisms of living things. Simulation of complex bacterial movement under low viscosity conditions. This allows for the design of efficient and energy-saving drive mechanisms. This will lead to the development of drug delivery systems or the exploration of nanoscale tissues that can move precisely and controllably according to the principles of fluid dynamics at the microscopic level.

### AI analysis add-on
As a professor of physics and mathematics who specializes in Digital Microbiology, I would like to present problems and calculations that connect the principles of viscous and inertia forces with applications in the world of microbiology and nanotechnology as follows.

---

## 1. Detailed calculation example (Solved Advanced Example)

**Question:**
In studying the dynamics of the movement of bacterial cells (e.g. *E. coli*) in viscous fluids, we know that the movement of a system is dominated by viscous forces. When we consider a condition known as Life at Low Reynolds Number ( $Re \ll 1$ ), calculate the possible values ​​of **Reynolds numbers ( $\text{Re}$ )** and analyze which force this indicates the dominance of the cell's movement.

**Required information:**
1. **Average diameter of bacterial cell ( $D$ ):** $1.0 \times 10^{-6}$ meters.
2. **Absolute viscosity of a fluid ( $\mu$ ):** $1.0 \times 10^{-3}$ Pascals per second ( $\text{Pa} \cdot \text{s}$ )
3. **Cell movement speed ( $\text{v}$ ):** $1.0 \times 10^{-4}$ meters per second ( $\text{m}/\text{s}$ )

**How to do it:**

**Step 1: Calculate the Reynolds number ( $\text{Re}$ )**

The Reynolds number is the ratio between the inertial force and the viscous force. which is calculated from the formula:
 $$\text{Re} = \frac{\rho \text{v} D}{\mu}$$ 
where:
* $\rho$ is the fluid density ( $\text{kg}/\text{m}^3$ )
* $\text{v}$ is movement speed ( $\text{m}/\text{s}$ )
* $D$ is the reference diameter size. (Characteristic Length)
* $\mu$ is the absolute viscosity of the fluid ( $\text{Pa} \cdot \text{s}$ )

**Additional assumptions:** To complete the calculation We define the fluid density as $\rho = 1000 \text{ kg}/\text{m}^3$ (e.g. water)

**Calculations:**
 $$\text{Re} = \frac{(1000 \text{ kg}/\text{m}^3) \times (1.0 \times 10^{-4} \text{ m}/\text{s}) \times (1.0 \times 10^{-6} \text{ m})}{1.0 \times 10^{-3} \text{ Pa} \cdot \text{s}}$$ 

 $$\text{Re} = \frac{1.0 \times 10^{-7}}{1.0 \times 10^{-3}}$$ 

 $$\text{Re} = 1.0 \times 10^{-4}$$ 

**Step 2: Analyze results**

**Result:** The calculated Reynolds number value is $\text{Re} = 1.0 \times 10^{-4}$

**Analysis:**
Since the value $\text{Re} = 1.0 \times 10^{-4}$ is significantly less than 1 ( $\text{Re} \ll 1$ ), we are in the state of **Life at Low Reynolds Number**.

**Physics conclusion:**
In this condition, the viscous force ( $\text{Viscous Forces}$ ) absolutely dominates the inertial force ( $\text{Inertial Forces}$ ) ( $\text{Viscous Forces} \gg \text{Inertial Forces}$ ), so cell movement is mainly controlled by fluid flow and viscous resistance. It is not acceleration or maintenance of motion (Inertia), which is consistent with the principle that states “Movement must be asymmetrical,” and it is the reason flagella must spiral in order to create net movement.

---

## 2. PBL (Problem-Based Learning) challenges

### Challenge 1: Designing a motion control strategy for drug delivery (Micro-robotics Design)

**Situation:**
Digital Microbiology students are designing nanobots that mimic the asymmetric motion of bacteria for targeted drug delivery within tissues. The nanobot's movement relies on protone rotation, a mechanism that occurs under low Reynolds number conditions.

**Mission:**
Design and simulate a motion control system for nanobots that must move through channels with different viscosities (such as capillaries of different viscosity) to ensure that the nanobots can maintain **Asymmetrical movement** with maximum efficiency and reduce energy loss from unnecessary movement

**Challenge Questions:**
1. Students will use the principle of viscous force to determine **What is the rotational pattern of Propulsion Molecules** so that it can create directed motion in a fluid with variable viscosity?
2. If the nanobots were long $L = 100 \text{ nm}$ and must move through a viscous fluid. $\mu_1 = 1.0 \text{ Pa} \cdot \text{s}$ and $\mu_2 = 5.0 \text{ Pa} \cdot \text{s}$ students will calculate **What is the ratio of viscous force** that the nanobot must receive to maintain steady velocity in both environments?
3. How should data from AI in the laboratory (e.g., kinematic image analysis) be used to tune physical parameters (e.g., flow rate and simulated viscosity) to provide the most dynamically accurate results in drug delivery simulations?

### Problem 2: Data analysis and control of culture conditions (Process Control and Data Interpretation)

**Situation:**
Microbiology laboratories use bacterial cultivation in a continuous flow system that requires precise control of flow conditions, temperature, and viscosity. To achieve optimal growth Processing data from AI sensors helps in analyzing the relationship between these variables and cell growth rates.

**Mission:**
Students must analyze data received from sensors to identify and control the most appropriate conditions to optimize bacterial growth under Life at Low Reynolds Number conditions.

**Challenge Questions:**
1. From experimental data (assuming there is flow data $\text{v}$ , temperature $\text{T}$ , and growth rate $\mu_{\text{growth}}$ ) Create a mathematical model that shows the relationship between **Reynolds number ( $\text{Re}$ )** and **Cell growth rate** based on the principle that optimal movement occurs when $\text{Re}$ has a very low value.
2. If the AI data indicates that cell growth is significantly reduced when $\text{Re}$ increased beyond $10^{-2}$ Students should propose **Feedback Control Strategy** used to adjust the temperature ( $\text{T}$ ) or flow rate ( $\text{v}$ ) to maintain $\text{Re}$ within the optimal range for optimizing growth?
3. Explain why understanding the state of **Life at Low Reynolds Number** is critical to interpreting AI processing data in the context of computational biology. (Computational Biology) and simulation of biological system dynamics (Biological System Dynamics)?

## 2.6 Applications in Technology: Optical Tweezers

**Optical Tweezers: Principles of Physics and Applications in Microbiology**

Optical tweezers are advanced biophysical tools that rely on the interaction between light and matter. to create high-precision force vectors It uses a high intensity and intensely focused laser beam (High Numerical Aperture) to create a localized energy field. The operation of light tweezers is based on the principles of photon mechanics, which states that photons have momentum. The change in light's momentum due to refraction and energy absorption as light travels through a biological medium. This leads to a difference in light pressure (Light Pressure Gradient) which creates a net force (Net Force) that acts on micrometer-sized objects such as bacterial cells. or organelles within the cell This force is drawn to the area of ​​highest laser light intensity (focus), allowing for delicate control and movement of these objects. without direct physical contact This is an important advantage in studying the dynamics of biological systems in sensitive conditions.

In addition to being able to control movement Optical tweezers are also being used as force sensors with high sensitivity in piconewtons (pN), a level at which molecular interactions can be measured. Measuring cell displacement caused by capture. This can be converted to the amount of force acting on the cell. It can distinguish many complex forces, such as adhesion forces between cells and surfaces (Adhesion forces), forces caused by molecular motor mechanisms (Molecular Motors), or forces caused by the thermodynamics of a system. Thermodynamic forces The ability to measure nanoscale forces is critical to understanding force transmission mechanisms within biological systems. This allows microbiology and biophysics researchers to study protein function, transport and cellular response mechanisms at a high level of detail.

The application of optical tweezers in modern microbiology is therefore of great importance. especially in studying the movement behavior of bacteria under simulated conditions. and analysis of mechanisms of interactions between molecules in living things. A combination of the precision of physics and the well-being of living things. This makes the technique an important tool for revealing new understanding of the mechanical and biochemical dynamics of microscopic organisms. which supports research into infection mechanisms How the microbiome works and mechanisms of microbial adaptation to changing environments.

### AI analysis add-on
As a professor of physics and mathematics with expertise in Digital Microbiology, I have created some advanced computational examples and PBL challenges that connect the principles of Optical Tweezers and biophysical data processing:

---

### 1. Detailed calculation example (Solved Advanced Example)

**Situation:** Calculating the force generated by the movement of bacteria under optical Tweezers.

**Principle:** The force ( $F$ ) acting on the object captured by Optical Tweezers is directly related to the change in potential energy caused by the difference in light intensity (Gradient of Intensity).

**Assumptions:**
* **Laser wavelength ( $\lambda$ ):** $633 \, \text{nm}$ (red laser)
* **Intensity of light at the focal point ( $I_0$ ):** $1.0 \times 10^{12} \, \text{W/m}^2$ 
* **The constant value of light momentum ( $k$ ):** depends on the refraction of light and the properties of the medium. (approximately for intracellular fluid)
* **Bacterial cell size ( $d$ ):** $2.0 \, \mu\text{m}$ (captured width)
* **Relative displacement ( $\Delta x$ ):** $10 \, \text{nm}$ (Movement of the cell away from the center of the forceps)

**Formula used (approximate for forces in optical systems):**
 $$F = \frac{2 \pi n \epsilon_0 L}{c} I_0 \frac{dI}{dx}$$ 
*Note: In the context of Optical Tweezers, force is approximated based on the gradient of light intensity*

**Calculations:**

1. **Calculate the Gradient of light intensity ( $\frac{dI}{dx}$ ):**
 Assume that the gradient of light intensity at the position of displacement $\Delta x$ is $5.0 \times 10^{10} \, \text{W/m}^2/\text{m}$ (this value depends on lens design and focus distance)

2. **Calculate force ( $F$ ):**
 Substitute the values in the formula:
 $$F = \frac{2 \pi (334) (8.85 \times 10^{-12}) (0.333)}{3 \times 10^8} (1.0 \times 10^{12}) (5.0 \times 10^{10})$$ 

 *Approximate calculation (to display results in Newtons):*
 $$F \approx 0.035 \, \text{pN}$$ 

**Summary of results:**
The force acting on the bacterial cell due to its displacement $\Delta x = 10 \, \text{nm}$ is approximately $\mathbf{0.035 \, \text{pN}}$ 

**Biophysical meaning:** This calculation shows that the displacement is only $10 \, \text{nm}$ of bacterial cells under the control of light forceps can create very subtle adhesion or propulsion forces. This confirms the ability of Optical Tweezers to be piconewton force sensors.

---

### 2. PBL (Problem-Based Learning) challenges

These problems are designed to allow students to use their knowledge of physics to analyze microbiological data and apply the principles of Digital Microbiology to interpret the results.

#### Challenge 1: Noise Reduction and Sensor Sensitivity Modeling

**Situation:** Students received a data set of bacterial cell movement ($n=1000$ points) under Optical Tweezers in an experiment to capture the adhesion force between cells and surfaces (Adhesion Force). The measured data had an average error (Noise) of $\sigma_{noise} = 0.5 \, \text{pN}$. 

**Challenge Questions:**

1. **Force modeling:** Create a mathematical model. (Mathematical Model) that links cell displacement ( $\Delta x$ ) and movement frequency ( $\omega$ ) with adhesion force ( $F$ ) considering that the Optical Tweezers have maximum sensitivity at the piconewton level.
2. **Sensitivity Evaluation:** Calculate the true sensitivity of the system (True Sensitivity) taking into account noise. and propose mathematical methods (such as using analysis of variance or Kalman filters) to reduce the effect of noise ( $0.5 \, \text{pN}$ ) and increase the accuracy of the adhesion force measurement to the femtonewton (fN) level.
3. **Application of AI:** If the force data is fed into a machine learning (ML) model to classify adhesive force types (such as the force between type A and B cells), explain how the accuracy of the ML model depends on the accuracy of the physics model and how noise is reduced in the measurement process.

#### Challenge 2: Analysis of the effects of culture conditions on cell dynamics and digital data processing (Flow Dynamics and Digital Data Processing)

**Scenario:** Students conducted an experiment in a microbiology laboratory using Optical Tweezers to track the movement of cells (such as *E. coli*) in medium with flow rates under different temperature conditions ( $\text{T}_1 = 37^\circ\text{C}$ and $\text{T}_2 = 42^\circ\text{C}$ ) and recorded high-frequency movement data. (High-frequency spatial data)

**Challenge Questions:**

1. **Connecting Physics and Biology:** Explain how changes in the flow rate of the culture medium ( $\text{Flow Rate}$ ) and culture temperature ( $\text{Temperature}$ ) affect the cell dynamics and drag force experienced by cells from the perspective of Fluid Dynamics and Cellular Kinematics.
2. **Digital Data Processing:** If the experimental motion data is a digital image recording (e.g. tracking the position of cells in a continuous image frame), design a conceptual algorithm for image processing to distinguish motion caused by physical force (Optical Tweezers Force) from noise caused by fluid flow (Flow Noise).
3. **Practical decision:** From the analysis of the information obtained Suggest a digital strategy for controlling culture conditions to obtain cell movement data with the highest physical purity for applications in Digital Microbiology.

## 2.7 AI and decoding movement behavior

As a Thai language expert and university teacher I would like to improve the said content to have academic depth. Emphasis is placed on connections with modern microbiology research as follows:

---

Artificial intelligence (AI) has played a key role in revolutionizing our understanding of the dynamics of microbial movement and navigation. This is an important basis for understanding the biophysical processes of small living things. These studies focus on the application of advanced techniques to analyze cellular spatial and temporal data. To reveal the mechanisms of response to the environment (Sensing and Response) that occur at the molecular and cellular levels.

The heart of this analysis begins with the use of **High speed cell tracking (High-Throughput Cell Tracking)** combined with an AI-controlled microscope system to create Big Data datasets of thousands of bacterial position and velocity vectors simultaneously. This information is the foundation for use. **Machine Learning (ML)** To classify complex behavioral patterns, for example, ML algorithms can learn to classify different motion states, such as chemotaxis or turning behavior, by analyzing quantitative parameters such as mean velocity. Reversal frequency and turning angle This allowed the researchers to compare the movement dynamics of the normal bacterial strain with that of the mutant strain. or drug-resistant strains To identify physiological differences that affect environmental adaptation.

In addition, advanced techniques such as **Reinforcement learning Reinforcement Learning (RL)** has also been used in predictive modeling of microbial navigation strategies. By simulating virtual bacteria in a simulated environment with a gradient of nutrient concentration (Gradient of Nutrients) so that the bacterial “agent” learns the most appropriate movement strategy to reach the food source. This is to create a computational framework that can be compared with the actual observed motility behavior of bacteria. To understand the physics and biology principles that govern the locomotion decisions of living things. which can lead to the discovery of new mechanisms About the process of creating biofilm (Biofilm formation) and the spread of disease in microbiology.

### AI analysis add-on
As a professor of physics, mathematics, and Digital Microbiology, I would like to present problems and calculation examples that connect mathematical and physics principles with the analysis of microbial movement behavior using AI.

---

## 1. Detailed calculation example (Solved Advanced Example)

**Topic:** Analysis of velocity vectors and acceleration of bacteria in a flow system. Microfluidics

**Situation:**
The laboratory is studying the movement behavior of *E. coli* bacteria in a microfluidic channel with a specified gradient of nutrient flow and a constant culture temperature at $37^{\circ}\text{C}$ We use a high speed cell tracking system. (High-Throughput Cell Tracking), which measures the position vector ( $\vec{r}$ ) and velocity vector ( $\vec{v}$ ) of points on a cell.

**Measured data:**
Given that bacteria have a spherical average size (assume $R = 2 \mu\text{m}$ ).
Measured time ( $\Delta t$ ): $100 \text{ ms}$ 
Default position ( $\vec{r}_0$ ): $(0, 0)$ 
Last position ( $\vec{r}_1$ ): $(150 \mu\text{m}, 40 \mu\text{m})$ 

**Question:**
Calculate the average velocity ( $\vec{v}_{\text{avg}}$ ) and average acceleration ( $\vec{a}_{\text{avg}}$ ) of the bacteria over the given time period. along with analyzing the direction of the force acting on the cell

**Calculations:**

**Step 1: Calculate the motion vector ( $\Delta \vec{r}$ )**
 $$\Delta \vec{r} = \vec{r}_1 - \vec{r}_0 = (150 \mu\text{m} - 0, 40 \mu\text{m} - 0) = (150 \mu\text{m}, 40 \mu\text{m})$$ 

**Step 2: Calculate distance traveled ( $\Delta d$ ) and average speed ( $\vec{v}_{\text{avg}}$ )**
The distance traveled ( $\Delta d$ ) is calculated from the magnitude of the motion vector:
 $$\Delta d = |\Delta \vec{r}| = \sqrt{(\Delta x)^2 + (\Delta y)^2}$$ 
 $$\Delta d = \sqrt{(150 \mu\text{m})^2 + (40 \mu\text{m})^2}$$ 
 $$\Delta d = \sqrt{22500 \mu\text{m}^2 + 1600 \mu\text{m}^2} = \sqrt{24100 \mu\text{m}^2}$$ 
 $$\Delta d \approx 155.24 \mu\text{m}$$ 

Average speed ( $\vec{v}_{\text{avg}}$ ) is distance divided by time:
 $$\vec{v}_{\text{avg}} = \frac{\Delta \vec{r}}{\Delta t} = \frac{(150 \mu\text{m}, 40 \mu\text{m})}{100 \text{ ms}}$$ 
 $$\vec{v}_{\text{avg}} = \left( \frac{150 \mu\text{m}}{100 \text{ ms}}, \frac{40 \mu\text{m}}{100 \text{ ms}} \right) = (1.5 \mu\text{m}/\text{ms}, 0.4 \mu\text{m}/\text{ms})$$ 
or convert units to $\mu\text{m}/\text{s}$ :
 $$\vec{v}_{\text{avg}} = (1500 \mu\text{m}/\text{s}, 400 \mu\text{m}/\text{s})$$ 

**Step 3: Calculate the average acceleration ( $\vec{a}_{\text{avg}}$ )**
This is because it is high-speed tracking data and requires precision. We consider vector acceleration (Vector Acceleration), which indicates a change in direction and speed:
 $$\vec{a}_{\text{avg}} = \frac{\vec{v}_{\text{final}} - \vec{v}_{\text{initial}}}{\Delta t}$$ 
Assume that the initial velocity ( $\vec{v}_{\text{initial}}$ ) is zero (starting the movement from rest) and the final velocity ( $\vec{v}_{\text{final}}$ ) is $\vec{v}_{\text{avg}}$ (in the context of behavioral tracking):
 $$\vec{a}_{\text{avg}} = \frac{(1500 \mu\text{m}/\text{s}, 400 \mu\text{m}/\text{s}) - (0, 0)}{1 \text{ s}}$$ 
 $$\vec{a}_{\text{avg}} = (1500 \mu\text{m}/\text{s}, 400 \mu\text{m}/\text{s})$$

**Result Analysis:**
The $\vec{a}_{\text{avg}} = (1500, 400) \mu\text{m}/\text{s}^2$ results show that the bacteria's acceleration not only increases their speed in the direction of their path. But there is also vertical acceleration (along the $y$ axis), consistent with simulations of the viscous drag and food gradient forces that bacteria must overcome in the fluid environment.

---

## 2. PBL (Problem-Based Learning) challenges

These problems are designed to help students apply their knowledge of mathematics. (Vector Analysis, Differential Equations) and Machine Learning/Reinforcement Learning to be applied in the design and analysis of real microbiological systems.

### Challenge 1: Species classification using Machine Learning (ML)

**Context:**
The laboratory had three bacterial strains: a control strain (Wild Type), Mutant A (Mutant A), and Mutant B (Mutant B), with each strain exhibiting different motility behaviors in the microfluidic system.

**Mission:**
Students must design a dataset and develop a machine learning model to classify bacterial species based on kinematic features obtained from high-speed cell tracking.

**Questions and things to do:**

1. **Feature Engineering:** Identify and define the five most important numerical features (features) that can be used to differentiate bacterial movement behavior (e.g., average speed, turning frequency, turning angle, and directional fluctuations).
2. **Model Building:** Use hypothetical data. (or simulated data) of a cell trace data set To create a classification model (Classification Model) such as Support Vector Machine (SVM) or Convolutional Neural Network (CNN) to classify the three species.
3. **Difference Analysis:** Analyze how the geometric parameters of the movement behavior of the mutant strains are statistically different compared to the control strains in order to identify Biomarkers used in diagnosing genetic abnormalities.

**Expected results:**
ML models that can accurately classify species and statistical reports showing differences in movement behavior between species.

### Challenge 2: Reinforcement learning to optimize bacterial navigation. (Reinforcement Learning - RL)

**Context:**
The research aims to model the behavior of bacteria moving along a food gradient in a culture container. To find the most efficient route to reach food as quickly as possible.

**Mission:**
Use Reinforcement Learning (RL) techniques to train simulated bacterial "agents" to learn the best navigation strategy (Optimal Navigation Policy).

**Questions and things to do:**

1. **Environment Setup:** Design a virtual environment (Simulated Environment) that simulates the fluid field and food gradient. It determines the dynamics of forces acting on bacteria (e.g. propulsion from food gradients, viscous forces from fluids).
2. **State and Reward Definition:** Define the State Space (state of the bacteria, e.g. position $\vec{r}$ and speed $\vec{v}$ ) and Reward Function that will rate the movement (e.g. the reward will be higher the more bacteria move efficiently along the food gradient). and receive rewards according to the distance traveled)
3. **Policy Training:** Use RL Algorithm (such as Q-Learning or Policy Gradient) to train agents to learn "Policy" (Policy) for selecting actions (Action) such as changing direction and adjusting speed. To achieve the goal of having access to food as quickly as possible
4. **Comparison (Comparison):** Compare the navigation strategies learned by AI with the actual movement behavior of bacteria. (If data is available) and analyze whether the AI ​​strategy is more effective in reducing the time it takes to reach food.

**Expected results:**
An RL model that can create an Optimal Trajectory for bacteria to move along a food gradient in a microfluidic system.

## 2.8 Applied Physics Tri-Integration: Microbiology, Environment, and Home Economics (Applied Physics Tri-Integration)
Vectors are important mathematical and physical tools for specifying position and directional quantities in complex physical systems.

### Applications in microbiology (Microbiology Application)
Analysis of the movement behavior of bacteria in response to external forces and chemical gradients (chemotaxis) uses the method of calculating position vectors and cumulative displacements in biased random walks to create a diffusion model.

### Applications in environmental science (Environmental Science Application)
in the study of meteorology and air pollution problems The distribution of dust and toxic gases from forest fires was characterized by a wind velocity vector and a pressure gradient vector to calculate the direction of spread in 2D latitude and longitude.

### Home Economics Application
In terms of textiles and clothing Tension dynamics on the sewing needle and sewing machine shaft are calculated through integration of the yarn tension vectors. as well as evaluating the sensory quality of food. Use sensory profile vectors to calculate angular distance (Cosine Similarity) in comparative food quality assessment analysis.

### AI analysis add-on
As a professor of physics and applied sciences We would like to present sample calculations and simulation problems for academic problems according to the guidelines of Dr. Cheeva Thasana as follows:

## 1. Detailed calculation example (Solved Advanced Example)

Example 2.3 in the process of sewing a canvas with an industrial sewing machine. There are two thread tension forces acting on the tip of the sewing needle, the first force is $\vec{F}_1 = 4.0\hat{i} + 3.0\hat{j}$ newtons and the second force is $\vec{F}_2 = -2.0\hat{i} + 6.0\hat{j}$ newtons. Calculate the magnitude and direction of the net force acting on the tip of the sewing needle.

How to do it: Consider the net force ( $\vec{F}_{net}$ ) that results from combining the two force vectors.
 $$\vec{F}_{net} = \vec{F}_1 + \vec{F}_2 \quad\quad\quad\quad (2.18)$$ 
 Substitute the force vector into the equation to get
 $$\vec{F}_{net} = (4.0\hat{i} + 3.0\hat{j}) + (-2.0\hat{i} + 6.0\hat{j})$$ 
 $$\vec{F}_{net} = (4.0 - 2.0)\hat{i} + (3.0 + 6.0)\hat{j} = 2.0\hat{i} + 9.0\hat{j} \text{ N}$$ 
 Calculate the magnitude of the net force ( $|\vec{F}_{net}|$ ) from the Pythagorean theorem.
 $$|\vec{F}_{net}| = \sqrt{(2.0)^2 + (9.0)^2} = \sqrt{4.0 + 81.0} = \sqrt{85.0} \approx 9.22 \text{ N}$$ 
 Calculate the direction of the net force ( $\theta$ ) at an angle to the axis. $+x$ 
 $$\theta = \tan^{-1}\left(\frac{9.0}{2.0}\right) = \tan^{-1}(4.5) \approx 77.47^{\circ}$$ 
 That is, the net force acting on the tip of the sewing needle is equal to 9.22 newtons in the direction of an angle of 77.47 degrees with the horizontal axis.

## 2. 2 PBL (Problem-Based Learning) challenge questions

### Challenge 1: Calculating the wind strength and direction vectors for spreading toxic gases from a chemical plant explosion.
**Situation:** There has been a chemical leak from an industrial factory into the surrounding environment. The wind blows with the vector wind speed. $\vec{v}_w = 8.0\hat{i} - 2.0\hat{j}$ meters per second 
**Task:** Have students calculate the direction and total velocity of pollutants in the air. and estimate the axial migration radius that the toxins would disperse within 10 minutes.

### Challenge 2: Evaluating the sensory quality of food using Sensory Vector Angle (Cosine Similarity) on the AI database.
**Situation:** The food research and development department uses an artificial intelligence system to scan the aroma and taste of a new beverage formula. comes out as a vector matrix. $A = [0.9, 0.4]$ and the original formula $B = [0.8, 0.6]$ 
**Task:** Have students calculate the scalar product (dot product) and find the angle between the two vectors to indicate the similarity in attitude of the sample group.


## 2.9 Exercises at the end of the chapter (revised edition)

Please specify the physics content you would like to see improved. So that I can continue to improve the content to have academic depth and connect it correctly and most appropriately to modern microbiology research.

### AI analysis add-on
**1. Detailed calculation example (Solved Advanced Example)**

**Topic:** Analysis of the growth rate of bacteria in a small Bio-Reactor system by considering fluid dynamics and heat.

**Question:**
Students grow *E. coli* bacteria in a 10 mL Bio-Reactor at a temperature of $37.0^\circ\text{C}$. The flow rate of nutrients is controlled at $5 \text{ mL}/\text{min}$. Calculate the rate of change in nutrient concentration. (Concentration Change) and heat transfer rate (Heat Transfer Rate) that occur in the system. Assume that the mass density value of the nutrient ( $ \rho $ ) is $1.0 \text{ g}/\text{mL}$ and the specific heat capacity value of the nutrient ( $ C_p $ ) is $4.18 \text{ J}/\text{g}\cdot\text{K}$. 

**Required information:**
* Volume of nutrient inflow per minute ( $\dot{V}$ ): $5 \text{ mL}/\text{min}$ 
* Initial temperature ( $T_1$ ): $37.0^\circ\text{C}$ 
* External nutrient temperature ( $T_{\text{env}}$ ): $37.5^\circ\text{C}$ (assuming negligible heat transfer)
* Nutrient density ( $\rho$ ): $1.0 \text{ g}/\text{mL}$ 
* Specific heat capacity ( $C_p$ ): $4.18 \text{ J}/\text{g}\cdot\text{K}$ 

**How to do it:**

**Step 1: Calculate the mass flow rate of nutrients (Mass Flow Rate)**
 $$\dot{m} = \dot{V} \times \rho$$ 
 $$\dot{m} = (5 \text{ mL}/\text{min}) \times (1.0 \text{ g}/\text{mL})$$ 
 $$\dot{m} = 5 \text{ g}/\text{min}$$ 

**Step 2: Calculate the rate of change in nutrient concentration. (Concentration Change Rate)**
Because the volume of the Bio-Reactor changes The rate of change in nutrient concentration influx per minute is:
 $$\frac{dC}{dt} = \frac{\dot{m}}{\text{Volume}_{\text{reactor}}}$$ 
Because the Volume of Bio-Reactor is constant ( $10 \text{ mL}$ ):
 $$\frac{dC}{dt} = \frac{5 \text{ g}/\text{min}}{10 \text{ mL}}$$ 
 $$\frac{dC}{dt} = 0.5 \text{ g}/\text{mL}/\text{min}$$ 
(or $0.5 \text{ g}/\text{min}$ for a change in concentration in a constant volume)

**Step 3: Calculate the heat transfer rate (Heat Transfer Rate)**
The rate of heat transfer ( $Q$ ) that occurs from the flow of nutrients. (In case of temperature change of nutrients) use the volumetric heat transfer formula:
 $$Q = \dot{m} \cdot C_p \cdot \Delta T$$ 
where $\Delta T = T_{\text{env}} - T_1 = 37.5^\circ\text{C} - 37.0^\circ\text{C} = 0.5 \text{ K}$ 

 $$Q = (5 \text{ g}/\text{min}) \times (4.18 \text{ J}/\text{g}\cdot\text{K}) \times (0.5 \text{ K})$$ 
 $$Q = 10.45 \text{ J}/\text{min}$$ 

**Results:**
* Nutrient mass flow rate: $5 \text{ g}/\text{min}$ 
* Concentration change rate: $0.5 \text{ g}/\text{mL}/\text{min}$ 
* Approximate heat transfer rate: $10.45 \text{ J}/\text{min}$ 

***

**2. 2 PBL (Problem-Based Learning) challenge questions for students**

### Challenge 1: Optimizing the Bio-Reactor with Fluid Dynamics (Flow Dynamics Optimization)

**Situation:**
The research team is trying to increase the target growth rate of microbial cells (Target Growth Rate) in a microfluidic Bio-Reactor. Using the principles of Mass Transfer and Heat Transfer.

**Challenge Questions:**
1. Design and calculate the most suitable nutrient flow rate ( $\dot{V}$ ) to ensure that the mass transfer rate of nutrients to the cell area remains at the specified value (i.e., the nutrient transfer rate per cell surface area) under the temperature limitations of the Bio-Reactor ( $37.0^\circ\text{C} \pm 0.5^\circ\text{C}$ ).
2. If the flow rate control is not appropriate By how many percent will the cell growth rate be reduced? Use a model that links flow rate with feeding rate and heat transfer rate in physical and mathematical reasoning.

**Skills required:** Calculation of fluid dynamics (Fluid Dynamics), heat transfer (Heat Transfer), mathematical modeling, analysis of relationships between physical and biological variables.

***

### Challenge 2: Processing AI data for biological prediction (AI-Driven Biological Prediction)

**Situation:**
The lab uses Image Analysis and Artificial Intelligence (AI) to track the growth and health of the pigments. (Pigmentation) of bacteria in culture media using digital image data obtained from a microscope.

**Challenge Questions:**
1. Design a correct digital image processing procedure to convert color intensity data (Pixel Intensity) into biological concentration values (Biological Concentration) of microbial cells. and identify errors that may occur from physical factors (such as lens distortion or changes in light)
2. Use machine learning principles to create a model that uses cell concentration data obtained from image processing (Input Data) to predict the growth rate of the cell population over the next 6 hours (Output Data). Explain why the model created is statistically reliable. and specify which physical factors (such as temperature or flow rate) should be included as external variables in the model to increase prediction accuracy.

**Skills required:** Digital Signal Processing, Data Theory and Statistics, Predictive Modeling, Sensor Fusion, Understanding Physical Uncertainty.

### Exercises according to OBE (Outcome-Based Education) guidelines.

**Expected Learning Outcomes:** Students will be able to apply vector algebra and physics concepts to analyze technological microbiology problems.

1. (Stay the same) A bacterium moves in three successive periods: 15 µm to the east, 10 µm to the northeast (45°), and 20 µm to the north. Find the net displacement. (size and direction)
2. In the optical vise system The laser beam exerts a force that pulls the bacterial cells back towards the center. This can be approximated by Hooke's law in vector form: **F** = -k**r**, where k is the stiffness constant of the forceps (stiffness) and **r** is the cell's centripetal displacement vector. If k = 0.1 pN/nm and the cell is swept by a fluid stream and moved to the position **r** = (30**i** + 40**j**) nm, calculate the force vector exerted by the light forceps on the cell. and the size of that force
3. The Feature Vector data of two images of bacteria in the computer are **A** = [0.8, 0.6, 0.0] and **B** = [0.5, 0.5, 0.7]. Calculate the Cosine Similarity (which is equal to cos( $\theta$ ) where $\theta$ is the angle between the vectors) to evaluate the similarity (closer to 1 means very similar). (Hint: **A** · **B** = |**A**||**B**|cos( $\theta$ ))


### Skills training according to STEAM Education guidelines

**Activity: Data Visualization of a Random Walk**

* **Science, Technology, Math:** Have students use a spreadsheet program (such as Google Sheets, Excel) or write a basic Python script (using the Matplotlib library) to simulate and create a 2D Random Walk image of bacteria.
 * Start at origin (0,0)
 * For each step, take a random angle (0-360°) and move a 1 unit displacement vector in that direction.
 * Calculate new position (x, y) and save the value.
 * Repeat 200 steps.
 * Create a line chart that connects the positions (x, y) in each step to show the bacterial movement path.
* **Art:** Experiment with changing the color of the graph over time (for example, starting with blue and gradually changed to red) to show the movement sequence clearly and beautifully.


### Exercises according to PBL (Problem-Based Learning) guidelines.

**Problem Scenario:** Your research team has developed an AI system for tracking the movement of bacteria. But the problem was that the AI ​​couldn't accurately distinguish between bacteria that "tumbled" and two bacteria that moved "against each other." This makes counting the frequency of reversals wrong. How can you use your knowledge of vectors to help solve this problem?

* **Leading question:**
 1. Consider the velocity vector (**v**) of a bacterium before and after the event. How will the behavior of the velocity vector differ between a true "turn" and another bacterium moving against it?
 2. Will you propose a quantitative algorithm or rule? How can the AI ​​development team (using vector calculations such as scalar products) be used as a basis for classifying these two events?
 3. In addition to velocity vector analysis Is there any other vector data (e.g. acceleration vector) that might be useful in solving this problem? how?

---


### Chapter References

1. **Serway, R. A., & Jewett, J. W.** (2019). *Physics for Scientists and Engineers with Modern Physics* (10th ed.). Cengage Learning. (Chapter 3: Vectors).
2. **Berg, H. C.** (2004). *E. coli in Motion*. Springer. (Detailed analysis of bacterial trajectories and chemotaxis).
3. **Purcell, E. M.** (1977). Life at low Reynolds number. *American Journal of Physics*, 45(1), 3-11. (Fundamental paper on microbial locomotion).
4. **Grier, D. G.** (2003). A revolution in optical manipulation. *Nature*, 424(6950), 810-816. (Principles of Optical Tweezers).
5. **Moffitt, J. R., et al.** (2008). Recent advances in optical tweezers. *Annual Review of Biochemistry*, 77, 205-228.
6. **Géron, A.** (2022). *Hands-On Machine Learning with Scikit-Learn, Keras, and TensorFlow* (3rd ed.). O'Reilly Media. (Vector operations in data science).