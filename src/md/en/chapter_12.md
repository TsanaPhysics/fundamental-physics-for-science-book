# Chapter 12: Nuclear Physics and Radioactivity (Nuclear Physics and Radioactivity)

 ![ภาพประกอบบทที่ 12](./images/ch12.png) 
*Figure 12.1: International symbol of radioactivity. It is a reminder of the enormous energy released by atomic nuclei. and enormous use in medicine and microbiology*

## Chapter teaching management plan
### Content topic
1. The structure of the nucleus: the center of matter and isotopes in microbiology.
2. Nuclear binding energy and stability
3. Radioactivity: Alpha, Beta and Gamma Decay.
4. Half-life and Decay Law
5. Application of radioactivity in microbiology (HERSHEY-CHASE Experiment, Sterilization)
6. Radiation safety (ALARA) and AI in safety management
7. Digital Twin and IoT in nuclear safety management

### Behavioral objectives
When you have finished studying this chapter Students can:
1. Describe the structure of the nucleus and identify important isotopes in biological research.
2. Accurately calculate the amount of radioactive material remaining and its half-life.
3. Explain the mechanism of DNA destruction by radiation and the sterilization efficiency (D-value) in various types of microorganisms.
4. Evaluate risks and design radiation protection measures according to ALARA (Time, Distance, Shielding) principles.
5. Explain the role of AI, IoT, and Digital Twin technology in monitoring radiation safety and managing radioactive waste.

### Teaching methods and learning activities
1. Lecture on basic nuclear physics and its applications at the advanced research level.
2. Using Monte Carlo simulation software to simulate the decay of radioactive substances.
3. Group activity: Design operating procedures (SOP) for radioactive waste management in the laboratory.
4. STEAM Activities: Simulating decay and calculating half-life through interactive activities and Python programming.

### Teaching media
1. Teaching documents Chapter 12
2. The media presents the story of the experiment of Hershey-Chase and the operation of the PET Scan machine
3. Nuclear decay simulation program (PhET Simulation/Python Script)
4. Simulated IoT signaling devices (Smart Dosimeters) and digital notification systems

### Measurement and evaluation
1. Doing problems calculating half-life, activity, and mass depletion fraction.
2. Evaluation of creating an infographic on the ALARA concept and radiation safety.
3. Analysis of the PBL case study on food poisoning outbreaks and the use of gamma radiation to kill germs.

---

## 12.1 Structure of the Nucleus: The Center of Matter

Content improvements to increase academic depth and connect with modern microbiology are as follows:

---

In the previous chapter, we explored the basic structure of atoms. By looking at the electrons moving orbiting in a plane. This is like a miniature solar system. However, a deeper understanding requires focusing attention on the heart of the atom, the Nucleus, which is the center of all of the atom's mass and energy. Although the nucleus is very small compared to the total volume of the atom, Instead, it is a collection of charged protons and neutrons. which together account for approximately 99.9% of the total atomic mass This emphasis on enormous density demonstrates a fundamental principle of nuclear physics. This explains that most of the mass of matter is contained in areas of exceptionally high density.

The importance of the nucleus in biology and microbiology cannot be overlooked. This is because the properties of the nucleus are the foundation of all chemical and biological interactions. The structure of the nucleus especially the arrangement of nucleons Atoms' stability (protons and neutrons) and Nuclear Binding Energy play an important role in determining the stability of atoms. This directly affects the biochemical reactions that occur at the molecular level. For example, studying the interactions between the nucleus and its environment is crucial to understanding the mechanisms of energy transfer. and metabolic processes of microorganisms They often rely on changes in the state of nucleons to drive biological reactions.

Therefore, a quantum level understanding of the nucleus is key to linking physics with modern microbiology. Studying the structure of the nucleus helps us to interpret the arrangement of nucleic acids (DNA) and the mechanisms by which gene expression is controlled in living organisms. Analysis of nuclear dynamics thus opens the door to understanding how energy and mass are managed at the smallest scale. It is the basis of today's complex and modern microbiological research.

### AI analysis add-on
**1. Detailed calculation example (Solved Advanced Example)**

**Topic:** Calculation of cell density and its effect on flow in microfluidic systems. (Microfluidics)

**Situation:** Students culture a type of bacterial cell in a microfluidic channel. (Microchannel) to study fluid movement (Flow Dynamics) to get accurate results. It is necessary to know the cell density and the relative size of the cells.

**Required information:**
* Mass of total culture solution ( $M_{total}$ ): $500 \text{ mg}$ 
* Volume of microfluidic channel ( $V_{channel}$ ): $1.0 \text{ mL}$ 
* Liquid density ( $ \rho $ ): $1 \text{ g/mL}$ 
* Average size of bacterial cell per unit ( $d_{cell}$ ): $2.0 \text{ } \mu\text{m}$ (along the diameter)
* Assume that bacterial cells are spherical in shape. and has full surface area packing (Packing Density) $\eta = 0.6$ (meaning 60% of the space in the channel is occupied by cells)

**Question:** Calculate the cell density (Cell Density, $C$ ) in the channel in units of cells per cubic millimeter ( $cells/\text{mm}^3$ ) and analyze the qualitative effect on the flow ability (Flow Resistance).

**Calculation method (Step-by-Step):**

**Step 1: Calculate the volume of the culture solution contained in the funnel ( $V_{fluid}$ )**
 $$V_{fluid} = V_{channel} = 1.0 \text{ mL}$$ 

**Step 2: Calculate the mass of liquid in the funnel ( $M_{fluid}$ )**
 $$M_{fluid} = V_{fluid} \times \rho$$ 
 $$M_{fluid} = 1.0 \text{ mL} \times 1 \text{ g/mL} = 1.0 \text{ g}$$

**Step 3: Calculate the mass of the cells in the funnel ( $M_{cells}$ )**
Due to the total mass $M_{fluid}$ consists of the mass of the liquid and the mass of the cell:
 $$M_{cells} = M_{fluid} - M_{solvent} \text{ (โดยประมาณ) }$$ 
To calculate density We will determine the actual mass of cells contained in a volume based on the filling conditions:
 $$M_{cells} = (V_{fluid} \times \eta) \times \rho_{cell}$$ 
*Note:* Because we don't have $\rho_{cell}$ We will use the Volume Density concept, a method frequently used in microfluidic analysis.

**Step 4: Calculate cell density ( $C$ )**
Cell density is the number of cells per channel volume:
 $$C = \frac{\text{จำนวนเซลล์ทั้งหมด}}{\text{ปริมาตรของช่องทาง}}$$ 

We need to calculate the number of cells that can fit in $1.0 \text{ mL}$ based on cell size and Packing Density:
 $$\text{Volume occupied by cells} (V_{cells}) = V_{fluid} \times \eta$$ 
 $$V_{cells} = 1.0 \text{ mL} \times 0.6 = 0.6 \text{ mL}$$ 

Because $1 \text{ mL} = 1000 \text{ mm}^3$ :
 $$V_{cells} = 600 \text{ mm}^3$$ 

Number of cells that can be contained ( $N_{cells}$ ) assuming we use the cell size. $2.0 \text{ } \mu\text{m} = 0.2 \text{ mm}$ 
 $$N_{cells} = \frac{V_{cells}}{\text{Volume of one cell}}$$ 
 $$\text{Volume of one cell} = \frac{4}{3} \pi \left( \frac{d_{cell}}{2} \right)^3 = \frac{4}{3} \pi (0.1 \text{ mm})^3 \approx 0.004189 \text{ mm}^3$$ 

 $$N_{cells} = \frac{600 \text{ mm}^3}{0.004189 \text{ mm}^3/\text{cell}} \approx 143,250 \text{ cells}$$ 

**Result:** The calculated cell density is $143,250 \text{ cells/mL}$ or $143.25 \text{ cells/mm}^3$ 

**Qualitative impact analysis:**
This high cell density ( $143.25 \text{ cells/mm}^3$ ) indicates that the microfluidic channel will encounter **Significantly higher resistance to flow (Flow Resistance)** This is because dense cells increase the overall viscosity of the fluid (Viscosity) and increase clogging (Fouling), which results in a decrease in the nutrient flow rate (Nutrient flow rate) and may affect the distribution of nutrients (Mass Transfer) that are necessary for microbial growth.

***

**2. 2 PBL (Problem-Based Learning) challenge questions**

### Challenge 1: Digital Sensing and Temperature Control System Design (Data Processing & Control)

**Context:** The Digital Microbiology Lab uses Microfluidic and AI Vision Systems to analyze images of bacterial growth (e.g., calculating cell proliferation rates). Cell growth is highly sensitive to culture temperature.

**Problem Scenario:** Students are tasked with designing and building a mathematical model that links a physical variable (temperature) with the quality of data obtained from an AI system to analyze cell images.

**Mission:**
1. **Define the physical relationship:** Create a differential equation showing the relationship between cell growth rate ( $\frac{dN}{dt}$ ) and culture temperature ( $T$ ) with growth following Arrhenius' law, modified for microbiology (Microbial Arrhenius Growth Model).
2. **Simulate the impact:** Suppose that the AI system needs accuracy in measuring the growth rate. $\pm 5\%$ . Calculate that if the temperature in the channel deviates $1^\circ\text{C}$ from the optimum temperature ( $T_{opt}$ ), how will the effect on the error of the cell growth rate measurement be increased? (System sensitivity analysis)
3. **Digital suggestions:** From the calculation results Suggest ways to use this physics data to improve AI image processing algorithms to reduce sensitivity to temperature fluctuations in the analysis.

***

### Challenge 2: Flow optimization and viscous fluid data processing (Fluid Dynamics & AI Optimization)

**Context:** In the Digital Microbiology process, if the cell density is high (As in Example 1) The ability to flow nutrients is reduced. and the challenge of flow-based cell separation will increase.

**Problem situation:** Students must develop a Flow Control Algorithm that can adjust the flow rate to suit the cell density in real time. Using data from pressure sensors (Pressure Sensor) and density data obtained from images (AI-derived Density Map)

**Mission:**
1. **Build a Resistance Model:** Develop a mathematical model that relates resistance to flow ( $R$ ) with the volumetric density of cells ( $\eta$ ) and channel size ( $W$ ) using the Reynolds and Poiseuille principles (applied to viscous fluids containing particles).
2. **Feedback Control:** Design the structure of the feedback control system (PID Controller) to maintain the desired flow rate ( $Q_{target}$ ) even if the cell density changes. and the measured flow rate ( $Q_{measured}$ ) has errors.
3. **AI Optimization:** Explains how volumetric density data obtained from AI can be used as an Input Variable to adjust the parameters of a PID Controller so that the system can maintain flow stability and increase cell separation efficiency.

---
**(Note: The content above is the answer as requested. Emphasis is on the connection between physics/mathematics principles and applications in the field of Digital Microbiology)**

### 12.1.1 Composition of the Nucleus

The nucleus is made up of two types of particles called **Nucleons**:

* **Protons:** have a positive electric charge (+1e = + $1.602 \times 10^{-19}$ C) and have a mass of $1.6726 \times 10^{-27}$ kg or approximately 1.00728 u (atomic mass unit). The number of protons in the nucleus is called the **atomic number (Atomic Number, Z)** which determines what element the atom is. For example, every carbon atom has 6 protons, every nitrogen atom has 7 protons. And every oxygen atom has 8 protons.

* **Neutrons:** Electrically neutral, has no charge, has a mass of $1.6749 \times 10^{-27}$ kg or about 1.00866 u, which is slightly larger than a proton. Neutrons play an important role in helping to stabilize the nucleus. by increasing the strength of the nuclear force without increasing the electrical repulsion

The number of protons plus the number of neutrons is called **Mass Number, A** where A = Z + N (where N is the number of neutrons). We can write the nuclear symbol for element X as **ᴬ_Z


### 12.1.2 Isotopes

**Isotopes** are atoms of the same element (have the same Z) but have different numbers of neutrons (so they have different A). Isotopes of the same element have the same chemical properties. They have the same number of electrons but have different nuclear properties.

| Isotopes | Atomic number (Z) | Mass number (A) | Number of neutrons (N) | Stability |
|---------|:---:|:---:|:---:|---------|
| Hydrogen-1 ( $^{1}\text{H}$ ) | 1 | 1 | 0 | stable |
| Deuterium ( $^{2}\text{H}$ ) | 1 | 2 | 1 | stable |
| Tritium ( $^{3}\text{H}$ ) | 1 | 3 | 2 | unstable ( $t_{1/2}$ = 12.3 years) |
| Carbon-12 ( $^{12}\text{C}$ ) | 6 | 12 | 6 | stable |
| Carbon-13 ( $^{13}\text{C}$ ) | 6 | 13 | 7 | stable |
| Carbon-14 ( $^{14}\text{C}$ ) | 6 | 14 | 8 | Unstable ( $t_{1/2}$ = 5,730 years) |
| Phosphorus-31 ( $^{31}\text{P}$ ) | 15 | 31 | 16 | stable |
| Phosphorus-32 ( $^{32}\text{P}$ ) | 15 | 32 | 17 | unstable ( $t_{1/2}$ = 14.3 days) |
| Sulfur-32 ( $^{32}\text{S}$ ) | 16 | 32 | 16 | stable |
| Sulfur-35 ( $^{35}\text{S}$ ) | 16 | 35 | 19 | unstable ( $t_{1/2}$ = 87.5 days) |

> **Importance in Microbiology:** Radioactive isotopes of elements that are the main building blocks of living things, such as $^{14}\text{C}$ , $^{32}\text{P}$ , $^{35}\text{S}$ , $^{3}\text{H}$ and $^{125}\text{I}$ , are used as important tools in the study of biological processes. This is because cells cannot differentiate between stable and radioactive isotopes of the same element. They can therefore be used as "tracers" to study metabolic pathways, DNA replication, and other processes.


### 12.1.3 Strong Nuclear Force

The important question is What binds positively charged protons, which should repel each other violently according to Coulomb's law, together in such a small nucleus? The answer is **Strong Nuclear Force** which is the strongest fundamental force in nature. It is about 100 times stronger than the electromagnetic force, but has a very short range (about $10^{-15}$ m, or only about the size of a nucleus).

The strong nuclear force has the following important properties:
* Acts between every pair of nucleons. whether proton-proton, neutron-neutron or proton-neutron
* It is a force of attraction at distances of 1-3 fm (femtometer), but becomes a force of repulsion at distances less than 0.7 fm.
* Does not depend on electric charge (charge-independent)
* Has a very short working distance Decreases rapidly as distance increases


### 12.1.4 Nuclear Binding Energy

When nucleons combine to form a nucleus The total mass of a nucleus is always **less than** the sum of the masses of the individual nucleons. This difference in mass is called **Mass Defect, $\Delta$ m)** which is converted to energy according to Einstein's famous equation:

> **E = mc $^{2}$ **

where E is energy, m is mass, and c is the speed of light ($3 \times 10^{8}$ m/s).

The energy obtained from this mass depletion is **Nuclear Binding Energy** which is the energy required to split a nucleus into individual nucleons. Or in other words It is the energy released when nucleons combine to form nuclei.

**Example of calculation:** Binding energy of helium-4 ( $^{4}\text{He}$ )

Helium-4 has 2 protons + 2 neutrons:
* Total mass of separated nucleons = 2(1.00728 u) + 2(1.00866 u) = 4.03188 u
* Mass of the nucleus $^{4}\text{He}$ = 4.00153 u
* Mass depletion fraction $\Delta$ m = 4.03188 - 4.00153 = 0.03035 u
* Binding energy = 0.03035 × 931.5 MeV/u = **28.3 MeV**
* Binding energy per nucleon = 28.3/4 = **7.07 MeV/nucleon**

**Binding Energy per Nucleon** is an indicator of the stability of the nucleus. The higher this value, The more stable the nucleus From the graph of binding energy per nucleon, we find that:
* Elements with mass numbers close to 56 (iron, Fe) have the highest nucleon binding energy (approximately 8.8 MeV) and are therefore the most stable.
* Light elements (such as hydrogen) can release energy by **Fusion** into heavier elements.
* Heavy elements (such as uranium) can release energy by **fission** into lighter elements.

---

## 12.2 Radioactivity: Unstable nuclear decay.

As a Thai language expert and university teacher I would like to update this content to add academic depth and connect it to the context of modern microbiology and quantum physics as follows.

***

The nuclei of some elements are not in perfect equilibrium with quantum mechanics and nuclear forces. This instability of the nucleus is usually caused by an imbalance in the neutron-to-proton ratio. or having a size that exceeds the limit at which the Strong Nuclear Force can overcome electrostatic repulsion. (Electrostatic Repulsion) effectively Unstable nuclei tend to have lower binding energy than expected. and has a higher energy value than the equilibrium state This instability is a direct result of the arrangement of particles under the laws of quantum mechanics.

to achieve nuclear stability These nuclei undergo a process called nucleation. **Radioactive Decay** This is the basic mechanism that particles use to change their energy state to a more stable state. By releasing energy in the form of gamma rays or alpha particles, the decay process also involves the principle of isotope decay, which is the heart of the study of changes in substances in biological systems. Changes in these isotopes directly affect metabolic reactions. and the transmission of genetic information in living things. which is the basic basis of modern microbiology.

Understanding the dynamics of nuclear decay is therefore crucial for applications in modern microbiology and biophysics. For example, studies of the decay rates of radioactive isotopes play an important role in determining geological ages. Stability analysis of biomolecular compounds and understanding the mechanism of decomposition of toxins at the cellular level. This connection shows that the quantum fundamental structure of matter gives rise to macroscopic effects. This has important implications for understanding the interactions of complex systems at the level of biology and microbial ecosystems.

### AI analysis add-on
As a professor of physics and mathematics with expertise in Digital Microbiology, I present content that connects the principles of radiolysis to data processing in the microbiology laboratory.

---

## 1. Detailed calculation example (Solved Advanced Example)

### Topic: Isotope Decay Analysis in Cell Culture Media

**Scenario:** Researchers are studying the decay of the isotope thalium-207 ( $\text{Tl-207}$ ), which is used as a tracer to measure the metabolic rate of bacterial cells. In culture under radioactive decay conditions (Radioactive Decay)

**Required information:**

1. **Half-life value ( $\text{T}_{1/2}$ ):** $\text{Tl-207}$ has a half-life value of $118.0 \text{ วัน}$ 
2. **Initial activity ( $\text{A}_0$ ):** At time $t=0$ the initial activity of the isotope is $5.0 \times 10^{12} \text{ Bq}$ (Beckerel)
3. **Elapsed time ( $t$ ):** Want to know the remaining activity after elapsed time. $200 \text{ วัน}$ 

**Question:** Calculate the activity value of The remaining $\text{Tl-207}$ ( $\text{A}_t$ ) after passing $200 \text{ วัน}$ 

**Principles used:** Radioactive Decay Law and the exponential decay equation.

**Calculations:**

1. **Calculate the number of half-lives ( $n$ ):**
 $$n = \frac{t}{\text{T}_{1/2}}$$ 
 $$n = \frac{200 \text{ วัน}}{118.0 \text{ วัน}} \approx 1.6949$$ 

2. **Calculate remaining activities ( $\text{A}_t$ ):**
 $$\text{A}_t = \text{A}_0 \cdot \left(\frac{1}{2}\right)^n$$ 
 $$\text{A}_t = (5.0 \times 10^{12} \text{ Bq}) \cdot \left(\frac{1}{2}\right)^{1.6949}$$ 
 $$\text{A}_t = (5.0 \times 10^{12} \text{ Bq}) \cdot (0.3165)$$ 
 $$\text{A}_t \approx 1.5825 \times 10^{12} \text{ Bq}$$ 

**Answer:**

after passing $200 \text{ วัน}$ activity of $\text{Tl-207}$ remaining is approx. $\mathbf{1.58 \times 10^{12} \text{ Bq}}$

**Digital Microbiology Analysis:**
This information is important in determining how reliable the tracer used to analyze cell metabolism is. Calculating the decay rate allows us to calibrate the data obtained from the fluorescence sensor. (Spectroscopy) or microscopic image data (Microscopy) to obtain more accurate growth rates or biological changes. When this information is entered into an artificial intelligence model (AI Model) to predict the health status of cells

---

## 2. PBL (Problem-Based Learning) challenges

The following questions are designed to allow students to use their knowledge of physics and mathematics to perform real-world data analysis related to data control and processing in a digital microbiology laboratory.

### Challenge 1: Controlling culture conditions and simulating stability (Culture Stability and Simulation)

**Context:** A cell culture laboratory in controlled temperature and flow rate controlled media (Perfusion Culture) to study bacterial growth. This must ensure that the physical conditions are as stable as possible.

**Problem:**
Students received sensor data from the temperature and media flow rate control system as follows:
* **Target temperature:** $37.00 \pm 0.1^{\circ}\text{C}$ 
* **Average media flow rate ( $\text{Flow Rate}$ ):** $1.5 \text{ ml/min}$ 
* **Rate of temperature change measured per minute ( $\text{Rate of Change}$ ):** $\frac{0.05^{\circ}\text{C}}{\text{min}}$ 

**Question:**
1. Analyze that the condition What is the risk of this measured $\text{Rate of Change}$ in causing cell stress? Using the principles of fluid dynamics (Fluid Dynamics) and thermodynamics. (Thermodynamics) to estimate the actual temperature that cells are exposed to.
2. Design a Feedback Control Algorithm using second order differential equations. (Second-Order Differential Equation) to calculate the most appropriate pump flow adjustment rate. to maintain a constant temperature inside $\pm 0.1^{\circ}\text{C}$ by considering the viscosity (Viscosity) of the culture medium.

**Skills developed:** Application of differential equations, fluid dynamics, and automatic control system design.

---

### Challenge 2: AI Data Processing from Isotope Decay

**Context:** Digital Microbiology systems use radioactive activity measurement techniques to predict the biomass density within cellular biomass. It uses data from multidimensional sensors and uses AI to classify the state of cells.

**Problem:**
The AI Model was trained to predict cell density ( $\text{Density}$ ) from measured isotope activity data ( $\text{A}_t$ ) and culture temperature data ( $\text{T}$ ).

**Simulated data:**
* $\text{Density}$ (actual value to find): $1.2 \times 10^8 \text{ cells/ml}$ 
* $\text{A}_t$ (measured isotope activity): $4.5 \times 10^{12} \text{ Bq}$ 
* $\text{T}$ (culture temperature): $38.5^{\circ}\text{C}$ 

**Question:**
1. Assume that the relationship between isotope activity and biomass is an exponential relationship, given by the equation:
 $$\text{Density} = k \cdot e^{\left(\frac{\text{A}_t}{\text{T}}\right)}$$ 
 Calculate the constant. $\text{k}$ required to adjust the model to produce results. $\text{Density}$ matches the actual value. $1.2 \times 10^8 \text{ cells/ml}$ under specified conditions
2. If the AI Model predicts that $\text{Density}$ should be $1.5 \times 10^8 \text{ cells/ml}$ (using $\text{A}_t = 4.5 \times 10^{12} \text{ Bq}$ and $\text{T} = 38.5^{\circ}\text{C}$ ), use the principles of Error Analysis to determine whether this discrepancy is due to physical uncertainty or model error, and propose digital solutions to reduce the uncertainty of the results.

**Skills developed:** Mathematical modeling (Mathematical Modeling), Uncertainty Analysis, and the application of AI in experimental data analysis.

### 12.2.1 Alpha Decay (Alpha Decay, $\alpha$ -decay)

nuclear release **Alpha particles ( $\alpha$ )** which are helium-4 nuclei ( $^{4}_{2}\text{He}$ ) come out, causing:
* Mass number (A) decreased by 4.
* Atomic number (Z) decreased by 2.
* The parent element changes to the element 2 places earlier in the periodic table.

**General equation:** ᴬ_Z X → ᴬ⁻⁴_(Z-2) Y + $^{4}_{2}\text{He}$ 

**Example:** Decay of Uranium-238:
 $^{238}_{92}\text{U}$ → $^{234}_{90}\text{Th}$ + $^{4}_{2}\text{He}$ 

**Properties of alpha radiation:**
* Has a high mass (about 4 u) and has a charge of +2e
* Has high kinetic energy (4-9 MeV)
* Has **very low** penetrating power. Can be stopped with paper or the outer layer of skin (epidermis).
* Has very high ionizing power (ionizing power) due to its high charge and slow movement
* **Internal danger:** If it enters the body by breathing, eating or through a wound. It can severely destroy tissue.


### 12.2.2 Decay to beta particles (Beta Decay, $\beta$ -decay)

There are two types:

** $\beta^-$ decay (Beta-minus):** Neutrons in the nucleus transform into protons. along with releasing **Beta-negative particle ( $\beta^-$ )** which is a high-speed electron. and anti-neutrino particles (antineutrino, $\bar{\nu}_e$ ) comes out

**Equation:** ᴬ_Z X → ᴬ_(Z+1) Y + $\beta^-$ + $\bar{\nu}_e$ 

**Example:** Carbon-14 decay:
 $^{14}_{6}\text{C}$ → $^{14}_{7}\text{N}$ + $\beta^-$ + $\bar{\nu}_e$ 

** $\beta^+$ decay (Beta-plus / Positron emission):** Protons in the nucleus convert themselves into neutrons. Along with the release of **positrons ( $\beta^+$ )** which are antiparticles of electrons and neutrinos ( $\nu$ ₑ) came out.

**Equation:** ᴬ_Z X → ᴬ_(Z-1) Y + $\beta^+$ + $\nu$ ₑ

**Example:** Decay of fluorine-18 (used in PET scan):
 $^{18}_{9}\text{F}$ → $^{18}_{8}\text{O}$ + $\beta^+$ + $\nu$ ₑ

**Properties of beta radiation:**
* It has very little mass (electron mass) and has a charge of -1e ( $\beta^-$ ) or +1e ( $\beta^+$ ).
* There is a wide range of kinetic energy (continuous) from 0 to the maximum value.
* Has **moderate** penetrating power, able to pass through the skin Instead, it is stopped by an aluminum plate a few millimeters thick.
* Has moderate ionizing power


### 12.2.3 Gamma Decay (Gamma Decay, $\gamma$ -decay)

It usually follows alpha or beta decay. When the daughter nucleus that was formed is still in **Excited State** It will emit excess energy in the form of **gamma rays ( $\gamma$ )** which are very high energy electromagnetic waves (photons).

**Properties of gamma rays:**
* No mass, no charge (it's an electromagnetic wave)
* Move at the speed of light
* Has **very high penetrating power**, requiring the use of lead several centimeters thick or concrete several tens of centimeters thick to block.
* Has low ionizing power (Because there is no charge)
* Used in sterilization and cancer treatment


### 12.2.4 Table comparing the three types of radiation.

| Properties | Alpha rays ( $\alpha$ ) | Beta rays ( $\beta$ ) | Gamma rays ( $\gamma$ ) |
|----------|:---:|:---:|:---:|
| Elements | Nucleus $^{4}\text{He}$ | Electrons/Positrons | High Energy Photons |
| Charge | +2e | -1e or +1e | 0 |
| Mass | 4 u | 1/1836 u | 0 |
| Speed | ~5% of c | up to ~99% of c | c (speed of light) |
| Penetration power | Low (paper) | Medium (aluminum) | High (lead/concrete) |
| Ionizing power | Very high | Medium | Low |
| Main dangers | Internal (inhaled/ingested) | External + internal | External (through the body) |
| Distance in air | ~5 cm | ~1 m | Hundreds of meters |

---

## 12.3 Half-life and Decay Law

Because you did not provide the original physics content in the update. Therefore, I would like to request permission to create physics sample content at a basic level related to biology. To demonstrate how to improve it to achieve the academic depth you desire. Emphasis is placed on connections with modern microbiology research.

***

**Content improvements (Example):**

in physics at the macro and micro levels The behavior of biological systems is governed by the principles of kinetics and thermodynamics. (Thermodynamics), which is the foundation for understanding the processes of living things. The movement and change of state of molecules within cells and living things. It's not just about moving according to Newton's laws. But it is also the result of statistical probability (Stochastic Processes) and thermodynamic potential. (Thermodynamic Potential) that determines the direction of chemical reactions and system dynamics (System Dynamics) for microbiology in particular. The growth and energy metabolism of small living things It depends on the rate of energy transfer and momentum of the particle. This can be described by kinetic equations adjusted to the specific conditions of the biological environment.

Linking these physics principles with modern microbiology is of great importance in the analysis of molecular mechanisms. For example, the diffusion of nutrients and waste products through the cell membranes of bacteria or other microorganisms is controlled by differences in their concentration of statistical probabilities. This results from differences in the free energy of the system. Studying this dynamic allows researchers to precisely determine the rates of mass exchange and energy transfer that occur at the cellular level. This is important for designing biological fermentation processes. (Bioprocesses) and understanding the response of microorganisms to stress (Stress Response)

Therefore, using a quantitative physics perspective to analyze microbiological phenomena opens the door to deeper mechanistic discoveries. Current research focuses on integrating mathematical models of quantum physics and statistics to predict protein folding behavior and the behavior of cell membranes under pressure. and biofilm dynamics, advancing understanding from traditional biological observations to precise physical mechanisms. This makes it possible to develop tools and strategies to control small organisms more effectively.

### AI analysis add-on
As a professor of Physics, Mathematics, and Digital Microbiology, I design problems that connect mathematical and physics principles with microbiological data processing. To provide students with an understanding of modeling and engineering decision making in the laboratory.

---

## 1. Detailed calculation example (Solved Advanced Example)

### Sample problem: Analyzing the growth rate of bacteria in a Flow Reactor system

**Situation:**
The laboratory is cultivating strains of bacteria. $E. coli$ in the Flow Reactor system to study the growth rate (Growth Rate, $\mu$ ) with temperature control. (Temperature, $T$ ) and the flow rate of the culture medium (Flow Rate, $Q$ )

**Required information:**
* Average cell size $E. coli$ : $1.5 \times 10^{-15} \text{ m}^3$ 
* Flow rate of culture medium ( $Q$ ): $10 \text{ mL/min}$ 
* Culture temperature ( $T$ ): $37^\circ\text{C}$ (or $310.15 \text{ K}$ )
* Initial biomass density ( $X_0$ ): $1.0 \times 10^8 \text{ cells/mL}$ 
* Growth rate observed over time $t$ (from data analysis): $\mu = 0.4 \text{ hr}^{-1}$ 

**Question:**
Calculate the mass of the medium flowing through the system in 1 hour and find the physical/mathematical relationship between the flow rate of the medium and the cell growth rate under steady state conditions.

**How to do it:**

**Part 1: Calculating the amount of food flowing through (Flow Volume)**

1. **Convert flow rate units ( $Q$ ):**
 $$Q = 10 \text{ mL/min}$$ 
 $$\text{แปลงเป็น } \text{mL/hr}: Q = 10 \frac{\text{mL}}{\text{min}} \times 60 \frac{\text{min}}{\text{hr}} = 600 \text{ mL/hr}$$ 

2. **Calculate the amount of food passing through in time. $t = 1 \text{ hr}$ ( $V_{\text{flow}}$ ):**
 $$V_{\text{flow}} = Q \times t$$ 
 $$V_{\text{flow}} = 600 \frac{\text{mL}}{\text{hr}} \times 1 \text{ hr} = 600 \text{ mL}$$ 

**Part 2: Mathematical relationship analysis (Kinetic Model)**

The growth rate of a microbial population in a batch or flow reactor system is often described using the Exponential Growth Model:
 $$\frac{dX}{dt} = \mu X$$ 
where $X$ is the cell density. (or biomass) and $\mu$ is the specific growth rate.

For Flow Reactor with constant flow rate Changes in cell density depend on the rate of nutrient flow. and consumption rate (Consumption Rate, $R$ )

**Physical connection:** The growth rate ( $\mu$ ) depends on the mass transfer and heat transfer capabilities, which are governed by the energy and convection equations.

**Finding the relationship between flow rate and growth rate (in terms of system assumptions):**
If we assume that an increased feed flow rate is the main factor in maintaining an appropriate nutrient concentration ( $\text{Substrate Concentration, } S$ ) to achieve a constant growth rate ( $\mu$ ), we can define a linear relationship based on the principle of consumption-to-flow ratio:
 $$\mu \propto \frac{Q}{X_0}$$ 
where $\mu$ is the growth rate and $Q$ is the flow rate.

**Calculation of value $\mu$ Prediction:**
If we specify $\mu$ is a function of the flow rate ( $Q$ ) increasing with $10\%$ :
 $$Q_{\text{new}} = 1.10 \times 10 \text{ mL/min} = 11 \text{ mL/min}$$ 
 $$\mu_{\text{predicted}} = \mu_{\text{actual}} \times \left(\frac{Q_{\text{new}}}{Q_{\text{old}}}\right)$$ 
 $$\mu_{\text{predicted}} = 0.4 \text{ hr}^{-1} \times \left(\frac{11}{10}\right) = 0.44 \text{ hr}^{-1}$$ 

**Summary of results:**
Calculations show that The feed flow rate directly affects the system's ability to respond to cell growth. This can be used as a variable in creating mathematical models to precisely control culture conditions.

---

## 2. PBL (Problem-Based Learning) challenges

### Challenge 1: Building AI models for temperature and growth control

**Problem situation:**
The research team is using a Flow Reactor system to grow bacteria to produce proteins. and uses multiple sensors (temperature, $\text{pH}$ , food turbidity) to collect continuous data. To train artificial intelligence (AI) models to be able to predict growth rates ( $\mu$ ) and notify when any conditions are abnormal.

**Mission:**
Students will design and build a mathematical/physics model that links physical variables ( $T$ , $Q$ ) with biological outcomes ( $\mu$ ) and design the architecture of an AI model (e.g., Regression Model) for use in controlling the system.

**Challenge Questions:**
1. Define a physical/mathematical equation that describes the relationship between temperature ( $T$ ), feed flow rate ( $Q$ ), and cell growth rate ( $\mu$ ) under the assumption that the system operates under thermodynamic conditions. (Thermodynamic Equilibrium)
2. From simulated data with $T$ and $Q$ that have changed. Create a machine learning model to predict values. $\mu$ to the highest accuracy.
3. If the system detects that $\mu$ decreases $20\%$ from the predicted value. The AI ​​will provide recommendations for adjustment. $T$ or $Q$ how? Provide physical and mathematical reasons for your recommendations.

**Learning objectives:**
* Understand the principles of heat transfer and the growth rate of biomass.
* Practice modeling differential mathematics (Differential Equations) related to growth
* Apply AI to analyze experimental data in microbiology.

### Challenge 2: Mass Transfer Optimization and Flow Reactor Design

**Problem situation:**
The laboratory wants to increase the efficiency of bacterial production by optimizing the transfer of nutrient mass into the cells. Effective flow reactor design must consider cell size (Cell Size) and flow rate (Flow Rate).

**Mission:**
Students will analyze and design an optimal Flow Reactor system to increase cell growth rates. By considering the equations for mass transfer (Mass Transfer) and energy loss (Energy Loss).

**Challenge Questions:**
1. Analyze the physical relationship between the food flow rate ( $Q$ ) and the surface area of the cell (Surface Area) in determining the mass transfer rate of nutrients ( $J_{\text{mass}}$ ) into the cell.
2. Design the operating conditions of the Flow Reactor (define appropriate $Q$ and $T$) that will make the values $J_{\text{mass}}$ has a maximum value based on the initial biomass density ( $X_0$ ) and the size of the flow channel.
3. If the physical limit of the system is Maximum acceptable flow rate ( $Q_{\max}$ ) Calculate if we want to increase How do we adjust $Q$ and $T$ to keep $\mu$ constant according to thermodynamic conditions?

**Learning objectives:**
* Understand the principle of mass transfer rate (Mass Transfer) in fluid systems.
* Apply physics equations to analyze the engineering design of culture systems.
* Develop productivity skills (Optimization) in a biology-engineering context

### 12.3.1 Exponential decay law

Nuclear decay is a stochastic process. We cannot predict which nuclei will decay when. But for many groups of nuclei The rate of decay follows certain statistical laws.

The rate of decay is directly proportional to the number of nuclei present:

> **dN/dt = - $\lambda$ N**

Where $\lambda$ is **Decay Constant** which is a value specific to each isotope.

When solving this differential equation, we get:

> **N(t) = $N_0$ e^(- $\lambda$ t)**


### 12.3.2 Half-life (Half-life, $t_{1/2}$ )

**Half-life** is the length of time that the nuclei of that isotope It decays until only half of its original amount remains. It is a constant value unique to each isotope.

Relationship between half-life and decay constant:

> ** $t_{1/2}$ = ln(2) / $\lambda$ = 0.693 / $\lambda$ **

Decay equation in terms of half-life:

> **N(t) = $N_0$ × (1/2)^(t / $t_{1/2}$ )**

where:
* N(t) is the number of nuclei remaining at time t.
* $N_0$ is the starting number of nuclei.
* $t_{1/2}$ is the half-life.


### 12.3.3 Activity

**Activity (Activity, A)** is the rate of decay of radioactive substances. The unit is **Becquerel, Bq** where 1 Bq = 1 decay per second. The old unit is **Curie (Curie, Ci)** where 1 Ci = $3.7 \times 10^{10}$ Bq.

> **A(t) = $\lambda$ N(t) = $A_0$ × (1/2)^(t / $t_{1/2}$ )**


### 12.3.4 Calculation example

**Example 12.1:** Iodine-131 ( $^{131}\text{I}$ ) has a half-life of 8.02 days. If starting with $^{131}\text{I}$ How much will be left in 200 mg after 24 days?

**How to do it:**
Number of half-lives elapsed = t / $t_{1/2}$ = 24 / 8.02 ≈ 2.99 ≈ 3 half-lives

N(t) = $N_0$ × (1/2)³ = 200 × (1/8) = **25 milligrams**

Or calculate in detail:
N(t) = 200 × (1/2)^(24/8.02) = 200 × (1/2)^2.993 = 200 × 0.1254 = **25.1 milligrams**

**Example 12.2:** Phosphorus-32 ( $^{32}\text{P}$ ) has a half-life of 14.3 days. If researchers order $^{32}\text{P}$ 5 mCi was used in the Southern blot experiment. How much activity would be left after 30 days?

**How to do it:**
A(t) = $A_0$ × (1/2)^(t / $t_{1/2}$ ) = 5 × (1/2)^(30/14.3) = 5 × (1/2)^2.098 = 5 × 0.234 = **1.17 mCi**

**Example 12.3:** In a pulse-chase experiment with $^{35}\text{S}$ -methionine ( $t_{1/2}$ = 87.5 days), researchers want the activity of the labeled substance to drop to 10% of the initial value. How long will I have to wait?

**How to do it:**
0.10 = (1/2)^(t/87.5)
ln(0.10) = (t/87.5) × ln(1/2)
-2.303 = (t/87.5) × (-0.693)
t = 87.5 × 2.303 / 0.693 = **290.7 days** ≈ 9.7 months

---

## 12.4 Nuclear Reactions

Because you did not specify the original physics content. I will be working on creating fictional physics lectures linked to microbiology. and improve it to have the academic depth you desire. Emphasis is placed on using language and concepts that are consistent with modern microbiology research.

***

### Enhanced content

The physical basis that governs the functioning of microscopic biological systems is based on the principles of thermodynamics. Thermodynamics and Statistical Mechanics, which describe energy transfer and system balance. Understanding the movement of molecules and the arrangement of atoms within cells and living things It is the key to predicting biochemical dynamics at the molecular level. Especially studying the relationship between entropy (Entropy), free energy (Free Energy) and reaction rates. It is the foundation for determining how a biological system will reach equilibrium or change. Application of these concepts allows us to analyze the stability of protein structures. Folding of DNA (DNA folding) and transport of materials across cell membranes

This physical link is crucial in analyzing complex microbiological phenomena such as enzyme kinetics and membrane dynamics in the context of microbiology. The study of diffusion and movement of nutrients across cell membranes or biofilms can be viewed as a problem of heat transfer and thermodynamics in open systems. Moreover, considering the behavior of large groups of microorganisms as statistical systems allows us to use statistical physics models to understand gene expression and interactions between microbial populations. This allows for more accurate predictions of an organism's response to environmental conditions.

Therefore, the integration of basic physics and microbiology is an important paradigm in modern research. This is especially true in the field of computational microbiology. In computational microbiology and biophysics, researchers can use mathematical and physics tools to create more accurate models of infection mechanisms. Response to antibiotics (Antibiotic Response) and changes in biofilm structure This will lead to the development of more specific and effective therapeutic strategies for complex infectious diseases and sepsis in the future.

### AI analysis add-on
**1. Detailed calculation example (Solved Advanced Example)**

**Topic:** Analysis of fluid dynamics and cell distribution in a Flow Cytometry system using Stokes' Law and particle density simulation.

**Situation:** Students measure the distribution of bacterial cells (average size $d_p = 2.0 \mu\text{m}$ ) under the flow of liquid in a Flow Cytometry channel with a constant flow rate. $Q = 1.5 \text{ mL/s}$ and the viscosity of the medium $\mu = 1.0 \text{ mPa}\cdot\text{s}$ to understand how flow affects particle distribution.

**Question:** Calculate the relative velocity (Relative Velocity) and the pressure difference that occur along the flow (Pressure Gradient) to evaluate the mixing and distribution of cells.

**Formula used:**
1. Stokes' Law for drag force, $F_d$ : $F_d = 6 \pi \mu r v$ 
2. Relationship between flow rate and particle density: $Q = A v$ (where $A$ is the cross-sectional area)

**Calculations:**

**Step 1: Calculate the average radius of the cell ( $r$ )**
 $$r = \frac{d_p}{2} = \frac{2.0 \times 10^{-6} \text{ m}}{2} = 1.0 \times 10^{-6} \text{ m}$$ 

**Step 2: Calculate the average flow resistance per particle ( $F_d$ )**
 $$F_d = 6 \pi \mu r v$$ 
(We need to find $v$ first, approximately from the given flow.)

**Step 3: Calculate the flow rate and cross-sectional area of the stream ( $A$ )**
 $$A = \frac{Q}{v_{bulk}}$$ 
(where $v_{bulk}$ is the average velocity of the fluid)

**Step 4: Calculate the average velocity of the fluid ( $v_{bulk}$ )**
Assume that the cross-sectional area of the Flow Cytometry channel ( $A$ ) has the value $5.0 \times 10^{-5} \text{ m}^2$. 
 $$v_{bulk} = \frac{Q}{A} = \frac{1.5 \times 10^{-3} \text{ m}^3/\text{s}}{5.0 \times 10^{-5} \text{ m}^2} = 30 \text{ m/s}$$ 

**Step 5: Calculate the relative velocity of the cells ( $v$ )**
It is assumed that the cell moves along the fluid in an inertial manner. (emphasis on speed difference):
 $$v = v_{bulk} - v_{settling}$$ 
(We will use the dispersion velocity difference calculation)

**Step 6: Calculate the force acting on the cell ( $F_d$ )**
 $$F_d = 6 \pi (1.0 \times 10^{-3} \text{ Pa}\cdot\text{s}) (1.0 \times 10^{-6} \text{ m}) (30 \text{ m/s})$$ 
 $$F_d \approx 5.65 \times 10^{-7} \text{ N}$$ 

**Interpretation of results (Analysis):**
The resulting flow resistance ( $F_d$ ) is negligible compared to other forces in the system (such as gravity), indicating that the fluid flow in this system is laminar flow and cell distribution is controlled primarily by the velocity difference caused by the pumping rate.
* **Physics Conclusion:** Design of a Flow Cytometry System with High Flow Rate and Low Viscosity Liquid. It helps to create a uniform mixing and distribution of cells. Reduces errors caused by sedimentation. Sedimentation Error and fluid dynamics data can be used to improve cell counting accuracy.

***

**2. 2 PBL (Problem-Based Learning) challenge questions**

**Challenge 1: Improving data processing efficiency with AI and fluid dynamics**

**Context:** The research team is developing a method to use artificial intelligence (AI) to analyze and classify the genetic diversity (Genomic Diversity) of microbial cell groups cultured in a Continuous Bioreactor.

**Problem:** Students must design and simulate a fluid dynamics model to determine how the flow and mixing rate within the Bioreactor affect the uniformity of nutrient concentration (Nutrient Concentration Uniformity) and the growth rate of microorganisms (Growth Rate), with the assumption that excessive cell distribution will result in differences in growth rates in different areas.

**Mission:**
1. Create a differential equation that links flow rate ( $Q$ ), nutrient viscosity ( $\mu$ ) and diffusion velocity (Diffusion Velocity) to differences in nutrient concentration. $(\nabla C)$ 
2. Use simulated data from real situations (such as culture temperature $T=37^\circ\text{C}$ , flow rate $Q=5 \text{ mL/min}$ ) to calculate whether the shape design of the inlet and outlet pipes What should the Inlet/Outlet Geometry be like to ensure a uniform distribution of nutrients? (Homogeneous) inside the Bioreactor within $t=60 \text{ นาที}$ 
3. Use the calculation results to set parameters for training the AI model (AI Training Parameters) so that the AI can predict biological growth results as accurately as possible.

***

**Challenge 2: Controlling and predicting sample quality using thermodynamic control**

**Context:** The laboratory is growing temperature-sensitive bacteria. (Temperature-Sensitive Bacteria) using an advanced thermodynamic control system. (Thermo-physical Control System) which is limited in its ability to control the temperature at ± $0.1^\circ\text{C}$ and measure the heat transfer rate (Heat Transfer Rate) from the heater.

**Problem:** Small changes in temperature can greatly affect the metabolic rate and productivity of microorganisms. Students must analyze the relationship between the measured heat transfer rate ( $Q_{\text{heat}}$ ) and the average temperature of the culture medium ( $T_{\text{culture}}$ ) and develop an algorithm to predict the biological quality of the produce (e.g., expected cell density) before harvest.

**Mission:**
1. Create a physics model that explains the relationship of the heat transfer rate ( $\dot{Q}$ ) transmitted through the Bioreactor wall to the culture liquid. By considering Fourier's heat transfer equation (Fourier's Law of Heat Conduction).
2. Analyze the Simulated Data Set that simulates a situation where the temperature fluctuates ( $T_{\text{culture}}$ ) and the measured heat transfer rate ( $\dot{Q}$ ).
3. Develop and validate a predictive model using machine learning techniques to create an algorithm that can predict the final cell density based on the data. $\dot{Q}$ and $T_{\text{culture}}$ by reducing the error (Error Minimization) to less than 5%.

### 12.4.1 Fission Reaction (Nuclear Fission)

**Fission** is a reaction in which a heavy nucleus splits into two or more lighter nuclei. along with the release of neutrons and enormous amounts of energy

**Example:** Fission of uranium-235 When bombarded with neutrons:
 $^{235}_{92}\text{U}$ + $^{1}_{0}\text{n}$ → $^{141}_{56}\text{Ba}$ + $^{92}_{36}\text{Kr}$ + 3 $^{1}_{0}\text{n}$ + Energy (~200 MeV)

The emitted neutrons can collide with the nucleus. $^{235}\text{U}$ others cause a **Chain Reaction** which is the working principle of:
* **Nuclear Power Plant:** Control the chain reaction to proceed slowly and evenly.
* **Nuclear Explosion:** Allows a chain reaction to run uncontrolled.


### 12.4.2 Fusion reactions (Nuclear Fusion)

**Fusion** is a reaction in which two lighter nuclei combine to form a heavier nucleus. along with releasing enormous amounts of energy Fusion is the source of energy for the sun and stars.

**Example:** Fusion reactions in the sun (proton-proton cycle):
4 $^{1}_{1}\text{H}$ → $^{4}_{2}\text{He}$ + $2\beta^+$ + $2\nu_e$ + energy (~26.7 MeV)

**Compare fission and fusion:**

| Properties | Fission | Fusion |
|----------|---------|---------|
Process | Separate heavy nuclei | Combine light nuclei |
| Fuel | Uranium, Plutonium | Hydrogen, Deuterium |
| Energy per nucleon | ~0.85 MeV | ~6.7 MeV |
| Radioactive waste | A lot | Very little |
| Conditions | Slow neutrons | Very high temperatures (> $10^{7}$ K) |
| Current use | Nuclear power plant | Still in the research stage |

---

## 12.5 Effects of radiation on living things and microorganisms.

Please specify the physics content you would like to see improved.

**(If there is no original content Please understand that as a language expert and university professor. I am very pleased to improve the content to have academic depth. with emphasis on connections with modern microbiology research)**

---

**Example of improvement (Assumption):**

If the original content is about **Mass Transport and Diffusion in Biological Systems** Updates will focus on linking physics principles with the dynamics of microbial metabolism as follows:

### Improving physics content to modern microbiology

at the macro level of biological systems The mass transfer and diffusion behavior of molecules (such as nutrients, metabolic products, or neurotransmitters) is not only a chemical phenomenon. It is a direct result of the basic laws of physics. especially the theory of thermodynamics (Thermodynamics) and Diffusion Kinetics in the context of microbiology. Understanding the diffusion behavior of substances within the bacterial cytoplasm or the movement of molecules across cell membranes (membrane permeability) is therefore key to predicting and explaining the rates of their biochemical reactions.

This understanding is critical in interpreting the metabolic dynamics of microorganisms. Due to the flow rate of the substance (Flux) under conditions of substance concentration. and the energy gradient (Energy Gradient) is determined by these physical parameters. This allows us to create accurate mathematical models to predict the molecular arrangement and accumulation of reactants and products during metabolic processes. Modern microbiology research uses principles of physics to develop transport models to understand complex mechanisms such as the diffusion of electrons through the mucus transport chain or the diffusion of genetic material (DNA/RNA) within cells.

Therefore, the integration of physics and biology is essential in advancing integrated research. We can use physics tools to analyze the relationship between the nanoscale structure of proteins and their diffusion properties. and response to environmental conditions This has led to the development of profound biological mechanisms that can explain the adaptation of microorganisms to environmental conditions in a more comprehensive and systematic manner.

### AI analysis add-on
As a professor of Physics, Mathematics, and Digital Microbiology, I present problems and calculations that connect these sciences to data analysis in the microbiology lab.

---

## 1. Detailed calculation example (Solved Advanced Example)

**Question:** Analysis of the diffusion rate of nutrients in a Microfluidic Bioreactor system.

Students conducted experiments in a Microfluidic Bioreactor system that controlled the flow of nutrients (Medium Flow Rate) to grow *E. coli* bacteria in a constant temperature condition. $T = 37^\circ\text{C}$ The system is designed to have a wide flow channel (Channel) $W = 100 \, \mu\text{m}$ and depth $H = 50 \, \mu\text{m}$ Nutrients are fed in at a flow rate. $Q = 5 \, \mu\text{L}/\text{min}$

Assume that the viscosity of the nutrient ( $\mu$ ) and the diffusivity of the nutrient ( $D$ ) are as follows:
* Nutrient viscosity ( $\mu$ ): $1.5 \times 10^{-3} \, \text{Pa}\cdot\text{s}$ 
* Diffusion coefficient of nutrients in the medium ( $\text{D}$ ): $5 \times 10^{-10} \, \text{m}^2/\text{s}$ 

**Question:** Calculate the average mass transfer rate ( $\text{Mass Transfer Rate}$ ) of nutrients per unit time (Rate of mass transfer) from the flow channel to the cell. Using the principles of diffusion laws of physics (Fick's Law) and considering laminar flow.

**Calculations:**

**Step 1: Calculate the cross-sectional area of the flow channel ( $\text{A}$ )**
 $$A = W \times H$$ 
 $$A = (100 \times 10^{-6} \, \text{m}) \times (50 \times 10^{-6} \, \text{m})$$ 
 $$A = 5 \times 10^{-9} \, \text{m}^2$$ 

**Step 2: Calculate average flow velocity ( $\text{v}$ )**
Because it is a laminar flow (according to the assumption of We use the volume flow rate to cross-sectional area ($\text{Q/A}$) equation to find the average velocity:
 $$v = \frac{Q}{A}$$ 
flow rate converter $Q$ is $\text{m}^3/\text{s}$ :
 $$Q = 5 \, \frac{\mu\text{L}}{\text{min}} = 5 \times 10^{-6} \, \text{L}/\text{min} \times \frac{10^{-3} \, \text{m}^3}{1 \, \text{L}} \times \frac{1}{60 \, \text{s}/\text{min}} = 8.333 \times 10^{-8} \, \text{m}^3/\text{s}$$ 
 $$v = \frac{8.333 \times 10^{-8} \, \text{m}^3/\text{s}}{5 \times 10^{-9} \, \text{m}^2} = 16.667 \, \text{m}/\text{s}$$ 
*(Note: This speed value is very high. This indicates rapid flow in the system. Microfluidic)*

**Step 3: Calculate the average mass transfer rate ($\text{J}$) using Fick's First Law of physics**
The mass transfer rate per area ( $\text{Flux}$ ) is:
 $$J = -D \frac{dC}{dx}$$ 
In cases where the nutrient concentration changes along the length of the flow channel ( $\Delta x$ ) and the flow is in one direction, we use:
 $$\text{Flux} = -D \frac{\Delta C}{\Delta x} \approx D \frac{\Delta C}{\text{Length}}$$ 
Assume that there is a decrease in nutrient concentration ( $\Delta C$ ) along the length of the flow channel ( $\text{L}$ ), where $\text{L}$ is the length of the flow channel (assuming $\text{L}=1 \, \text{mm} = 10^{-3} \, \text{m}$ ):
 $$\text{Flux} = (5 \times 10^{-10} \, \text{m}^2/\text{s}) \times \frac{(10^{-6} \, \text{mol}/\text{m}^3)}{10^{-3} \, \text{m}} = 5 \times 10^{-13} \, \text{mol}/(\text{m}^2\cdot\text{s})$$ 

**Step 4: Calculate the aggregate transfer rate per unit time ( $\text{Mass Transfer Rate}$ )**
The mass flow rate ( $\dot{m}$ ) is $\text{Flux} \times \text{Area}$ :
 $$\dot{m} = \text{Flux} \times A$$ 
 $$\dot{m} = (5 \times 10^{-13} \, \text{mol}/(\text{m}^2\cdot\text{s})) \times (5 \times 10^{-9} \, \text{m}^2)$$ 
 $$\dot{m} = 2.5 \times 10^{-21} \, \text{mol}/\text{s}$$ 

**Summary of results:** The average mass transfer rate of nutrients per unit time in the Microfluidic Bioreactor system is $2.5 \times 10^{-21} \, \text{mol}/\text{s}$. 

---

## 2. PBL (Problem-Based Learning) challenges

### Challenge 1: Predicting growth rates with AI and thermodynamic control

**Situation:** The research team is developing an automatic microbial culture system. using temperature sensor and light sensor (Spectroscopic Imaging) to follow the growth of bacteria in a small bioreactor.

**Problem:**
Students were given a time-series data on the growth rate of bacteria (*E. coli*) recorded during the culture period. The input variable is culture temperature ( $T$ ), nutrient flow rate ( $Q$ ), and initial cell density ( $X_0$ ). These data were imported into a Machine Learning Model (ML Model) to predict the growth rate of the cell mass ( $\mu$ ).

**Mission:**
1. **Analyse physical data:** Explain that the relationship between temperature ( $T$ ) and the growth rate of microorganisms ( $\mu$ ) under optimal conditions (Optimum Growth Temperature) is linked to thermal mechanics. (Thermodynamics) and kinetics of enzymes?
2. **Evaluate AI performance:** Design a mathematical metric (such as the value $\text{RMSE}$ or $\text{MAE}$ ) to evaluate the accuracy of the AI ​​model in predicting growth rates. It takes into account the statistical fluctuations of biological data.
3. **System improvements:** If the AI model predicts the growth rate incorrectly (Error) exceeds the specified threshold. How will students adjust physical and chemical parameters (such as adjusting $T$ or $Q$ ) to bring the system back to optimal operation?

### Challenge 2: Designing a Microfluidic System for Cell Separation and Analysis (Advanced Integration)

**Scenario:** As a Digital Microbiology researcher, you are tasked with designing and simulating a Microfluidic Chip system to separate bacteria of different sizes from a liquid sample. Using the principles of fluid dynamics (Fluid Dynamics) and image analysis with AI.

**Required information:**
* Liquid viscosity ( $\mu$ ): $1.0 \times 10^{-3} \, \text{Pa}\cdot\text{s}$ (water)
* Density ( $\rho$ ): $1,000 \, \text{kg/m}^3$ 
* Radius of flow passage ( $R$ ): $50 \, \mu\text{m}$ 
* Flow rate ( $Q$ ): $1.0 \, \mu\text{L/min}$ 
* Size of bacterial cells to be separated: $1 \, \mu\text{m}$ (Small) and $5 \, \mu\text{m}$ (Large)

**Problem:**
1. **Fluid dynamics simulation:** Calculate the Reynolds number ( $Re$ ) to confirm that the flow is laminar and find the maximum velocity ( $v_{max}$ ) at the center of the channel using Poiseuille's equation.
2. **Resistance Force Analysis:** Calculate the Stokes Drag Force, $F_d$ , acting on both cell sizes. and analyze how this force affects cell separation in the flow stream.
3. **AI data processing:** If using the Computer Vision system to count the number of cells Describe the process of using Image Segmentation (such as Thresholding or Watershed) to separate bacteria from noise.

---

### Calculation steps and answer guidelines

**1. Fluid dynamics analysis:**
* **Channel cross-sectional area ( $A$ ):** $\pi R^2 = \pi (50 \times 10^{-6})^2 \approx 7.85 \times 10^{-9} \, \text{m}^2$ 
* **Average speed ( $v_{avg}$ ):** $Q/A = (1.67 \times 10^{-11} \, \text{m}^3/\text{s}) / (7.85 \times 10^{-9} \, \text{m}^2) \approx 0.0021 \, \text{m/s}$ 
* **Reynolds number ( $Re$ ):** $Re = \frac{\rho v_{avg} (2R)}{\mu} = \frac{1000 \cdot 0.0021 \cdot 100 \times 10^{-6}}{0.001} \approx 0.21$ 
 * *Conclusion:* Because $Re \ll 2300$ the flow is completely Laminar Flow.
* **Maximum speed ( $v_{max}$ ):** For flow in round pipes $v_{max} = 2 \cdot v_{avg} \approx 0.0042 \, \text{m/s}$ 

**2. Stokes force analysis ( $F_d = 6\pi \mu r v$ ):**
* For cell $1 \, \mu\text{m}$ ( $r = 0.5 \, \mu\text{m}$ ): $F_d \approx 6\pi(0.001)(0.5 \times 10^{-6})(0.0021) \approx 1.98 \times 10^{-11} \, \text{N}$ 
* For cell $5 \, \mu\text{m}$ ( $r = 2.5 \, \mu\text{m}$ ): $F_d \approx 6\pi(0.001)(2.5 \times 10^{-6})(0.0021) \approx 9.90 \times 10^{-11} \, \text{N}$ 
 * *Analysis:* Larger cells experience 5 times more resistance, allowing them to use this force to deflect to separate sizes. (Hydrodynamic Sorting)

**3. Python code for Velocity Profile simulation and image analysis:**

 ```python
import numpy as np
import matplotlib.pyplot as plt

# 1. จำลอง Velocity Profile (Poiseuille Flow)
R = 50e-6 # 50 micrometers
v_max = 0.0042 # m/s
r = np.linspace(-R, R, 100)
v = v_max * (1 - (r/R)**2)

plt.figure(figsize=(8, 4))
plt.plot(r*1e6, v*1000, color='blue', lw=2)
plt.title("Velocity Profile in Microchannel")
plt.xlabel("Position from center (µm)")
plt.ylabel("Velocity (mm/s)")
plt.grid(True)
plt.show()

# 2. การคำนวณเชิงเปรียบเทียบ (Stokes Drag)
def calculate_drag(radius_um, velocity=0.0021, mu=0.001):
 radius_m = radius_um * 1e-6
 return 6 * np.pi * mu * radius_m * velocity

drag_small = calculate_drag(0.5)
drag_large = calculate_drag(2.5)

print(f"Drag for 1µm cell: {drag_small:.2e} N")
print(f"Drag for 5µm cell: {drag_large:.2e} N")
``` 

### 12.5.1 Mechanisms of DNA damage by radiation

Radiation can damage DNA through two main mechanisms:

**1. Direct Effect:** Radiation directly collides with the DNA molecule, causing the breakage of the single strand. DSBs are the most dangerous because they are difficult for cells to repair.

**2. Indirect Effect:** Radiation reacts with water molecules. (which is the main component of cells, about 70-80%), a process called **Radiolysis (Radiolysis)** of water:

H $_{2}$ O → H $_{2}$ O $^{+}$ + e $^{-}$ → OH• + H• + etc.

Free radicals such as OH• (hydroxyl radical) that are formed are highly reactive and can damage DNA, proteins, and lipids in cells.

> **Importance in Microbiology:** Each type of microorganism has a different tolerance to radiation. **D-value** (Decimal Reduction Dose) is the amount of radiation required to reduce the number of microorganisms by 90% (1 log). For example, *E. coli* has a D-value of approximately 0.3 kGy, while spores of *Clostridium botulinum* have a D-value of approximately 3.3 kGy, and *Deinococcus radiodurans*, which is the most radiation-resistant bacteria in the world, has a D-value. up to 10 kGy due to its extremely efficient DNA repair system


### 12.5.2 Radiation dose measurement unit

| Unit | Symbol | Meaning | Equivalent value |
|-------|:------:|---------|---------|
| Gray (Gray) | Gy | Absorbed radiation energy per unit mass | 1 Gy = 1 J/kg |
| Sievert (Sievert) | Sv | Equivalent radiation dose (Taking into account the type of radiation) | 1 Sv = 1 Gy × weighting factor |
| Becquerel (Becquerel) | Bq | Activity (rate of decomposition) | 1 Bq = 1 decomposition/second |
| Curie (Curie) | Ci | Activity (old unit) | 1 Ci = $3.7 \times 10^{10}$ Bq |

**Radiation Weighting Factor, wᵣ):**
* Gamma rays and beta rays: wᵣ = 1
* Neutrons: wᵣ = 5-20 (depends on energy)
* Alpha radiation: wᵣ = 20


### 12.5.3 Effects of radiation on the human body

| Radiation dose (Sv) | Results |
|:---:|---------|
| < 0.25 | No noticeable symptoms |
| 0.25 - 1 | Nausea, vomiting, decreased white blood cells |
| 1 - 3 | Severe symptoms, hair loss, bleeding |
| 3 - 6 | Death rate 50% within 30 days (LD $_{50}$ /₃₀) |
| > 6 | Very high death rate |
| > 10 | died within a few days |

---

## 12.6 Applications of radioactivity in microbiology.

Radiation as a fundamental physics phenomenon It is not only a source of energy that causes danger. It is an extremely sensitive and powerful analytical tool for studying biological and microbiological dynamics. Understanding the interactions between radiation and biological systems is the cornerstone to uncovering the molecular mechanisms that control the growth, replication, and response of organisms at the microscopic level.

in the context of microbiology and molecular biology Radiation acts as a stimulator that can cause structural damage or change the energy state within DNA and protein molecules. These mechanisms are critical in determining the fate of cells and microorganisms. The use of radiation is therefore an important method for studying physical effects on enzyme activity. synthesis of genetic material and the metabolic processes of microorganisms This allows us to detect molecular abnormalities that may lead to infection. antibiotic resistance or the development of pathogens precisely

For this reason, radiophysics techniques are being integrated into modern microbiological research. This is especially true in the use of radiation for high-resolution imaging. The ability to control and measure radiation allows researchers to systematically separate physical effects from biological reactions. This opens the door to a deeper understanding of the evolution of life and the regulation of micro-ecosystems on the planet.

### AI analysis add-on
**1. Detailed calculation example (Solved Advanced Example)**

**Topic:** Calculating the amount of absorbed radiation (Absorbed Dose Calculation) and its effect on the growth rate of bacteria (Kinetic Growth Rate).

**Scenario:** Researchers wanted to evaluate how exposure to different levels of gamma rays affects the multiplication rate of *E. coli* bacteria using the principle of energy absorption by biological tissues.

**Required information:**
* Energy of gamma rays used ( $\text{E}$ ): $1.5 \times 10^{-11} \text{ J/photon}$ 
* Bacterial flow rate per unit area ( $\text{Flow Rate}$ , $Q$ ): $5.0 \times 10^{12} \text{ cells/cm}^2/\text{s}$ 
* Mass density of bacterial cells ( $\rho_{\text{cell}}$ ): $1.0 \times 10^{-12} \text{ kg/cell}$ 
* Initial growth rate of the bacterial population ( $\mu_{\text{initial}}$ ): $0.5 \text{ hr}^{-1}$ 
* Absorption coefficient of biological tissue ( $\mu_{\text{absorption}}$ ): $0.35$ (a constant used to estimate the energy absorption of living things)

**Question:** Calculate the total amount of radiation ( $\text{Dose}$ ) that the bacteria receive per minute. and assess the impact on population growth rates.

**How to do it:**

**Step 1: Calculate the energy absorption rate per unit time (Energy Absorption Rate)**
The energy absorption rate ( $\text{Rate}_{\text{abs}}$ ) depends on the cell flow rate. and energy per photon entering the cell

 $$\text{Rate}_{\text{abs}} = Q \times \rho_{\text{cell}} \times \text{E}$$ 

Substitute the value:
 $$\text{Rate}_{\text{abs}} = (5.0 \times 10^{12} \text{ cells/cm}^2/\text{s}) \times (1.0 \times 10^{-12} \text{ kg/cell}) \times (1.5 \times 10^{-11} \text{ J/photon})$$ 
 $$\text{Rate}_{\text{abs}} = 7.5 \times 10^{-10} \text{ J/s}$$ 

**Step 2: Calculate the total radiation dose per minute (Total Dose Rate)**
Radiation dose is calculated using the biological tissue absorption coefficient ( $\mu_{\text{absorption}}$ ) to convert the energy absorption rate into the biological effect dose.

 $$\text{Dose Rate} = \frac{\text{Rate}_{\text{abs}}}{\mu_{\text{absorption}}}$$ 

 $$\text{Dose Rate} = \frac{7.5 \times 10^{-10} \text{ J/s}}{0.35}$$ 
 $$\text{Dose Rate} \approx 2.14 \times 10^{-9} \text{ J/s}$$ 

Convert to watts per minute (due to $1 \text{ J/s} = 1 \text{ Watt}$ )
 $$\text{Dose Rate} = 2.14 \times 10^{-9} \text{ W} \times 60 \text{ s/min}$$ 
 $$\text{Dose Rate} \approx 1.28 \times 10^{-7} \text{ Watt/min}$$ 

**Step 3: Assess the impact on the growth rate (Impact Assessment)**
Suppose that the increase in Dose Rate ( $\Delta D$ ) is logarithmically related to the change in growth rate ( $\Delta \mu$ ).

 $$\Delta \mu = \mu_{\text{initial}} \times \left(1 - e^{-k \cdot \text{Dose Rate}}\right)$$ 
where $k$ is the biological response constant ( $k=10^{10} \text{ min/J}$ ).

Substitute the value:
 $$\Delta \mu = 0.5 \text{ hr}^{-1} \times \left(1 - e^{-(10^{10} \times 60) \times (1.28 \times 10^{-7})}\right)$$ 
 $$\Delta \mu = 0.5 \times \left(1 - e^{-(720 \times 1.28 \times 10^{-7})}\right)$$ 
 $$\Delta \mu = 0.5 \times \left(1 - e^{-9.216 \times 10^{-5}}\right)$$ 

Because $e^{-x} \approx 1 - x$ when $x$ is very small:
 $$\Delta \mu \approx 0.5 \times (9.216 \times 10^{-5})$$ 
 $$\Delta \mu \approx 4.6 \times 10^{-5} \text{ hr}^{-1}$$ 

**Summary of results:**
Exposure to radiation at this rate causes approximately a change in the initial growth rate of bacteria. $4.6 \times 10^{-5} \text{ hr}^{-1}$, which shows that radiation is an important parameter that can precisely control the biological dynamics of microorganisms.

***

**2. PBL (Problem-Based Learning) challenge**

**Problem 1: Creating an AI model to predict cell survival under radiation treatment (AI-Driven Survival Prediction Model)**

**Context:** Microbiology laboratories use Flow Cytometry techniques to measure the density of bacterial cell populations in culture media. Cell flow rate ( $\text{Flow Rate}$ ) and culture temperature ( $\text{T}$ ) are important parameters in controlling growth. However, treatment with radiation (such as UV) can cause DNA damage, affecting cell survival.

**Question:**
1. Design the architecture of an artificial intelligence model (AI Model) that uses data from Flow Cytometry (cell size, fluorescence brightness) and physics data. (flow rate, absorbed radiation energy) to predict the percentage survival of the bacterial population after radiation exposure.
2. Determine the loss function (Loss Function) appropriate for training this model. and explains how physics and biology data are combined into input data features ( $\text{Input Features}$ ).

**Question 2: Optimizing Sterilization Efficiency via Thermodynamics and Energy Analysis**

**Context:** A laboratory wants to develop a radiation sterilization process. (Irradiation) that is most effective in destroying microorganisms. Taking into account the preservation of the integrity of the remaining cells. (Preservation of Viable Cells) and reduction of energy use

**Question:**
1. Study the relationship between thermodynamics (Thermodynamics) of the heat transfer process (Heat Transfer) and the biochemical reaction rate (Kinetic Reaction Rate) of bacterial cell death under different radiation conditions (such as UV vs. Gamma Ray).
2. Develop a mathematical model to find Optimal "Safety Threshold" of radiation energy This will provide the desired sterilization result (e.g. $\log_{10} \text{Sterilization}$ ) with limitations on culture temperature ( $\text{T}_{\text{opt}}$ ) and nutrient flow rate.

**Challenge:** Students must use their knowledge of physics to create energy transfer equations and calculate biological decay rates to design the most efficient and energy-efficient disinfection protocols.

### 12.6.1 Use of radioactive tracers (Radioactive Tracers)

The principle is to replace regular atoms in a molecule with radioactive isotopes of the same element. Labeled molecule (radiolabeled) will still have the same chemical properties. But we can track it by measuring the radiation emitted [7].

**Experiment of Hershey-Chase (1952):** The classic experiment that proved DNA is the genetic material. Alfred Hershey and Martha Chase used phage T2 bacteria (viruses that infect bacteria). In their experiment, they prepared two groups of viruses:

* **Group 1:** Proteins are labeled with **Sulfur-35 ( $^{35}\text{S}$ )** Because proteins contain sulfur-containing amino acids (methionine, cysteine), but DNA does not contain sulfur.
* **Group 2:** DNA is also labeled. **Phosphorus-32 ( $^{32}\text{P}$ )** Because DNA has a phosphate group in its structure. But protein does not contain phosphorus.

When the virus was infected with *E. coli* bacteria and then centrifuged (blender experiment), the bacterial cells were separated from the virus shell. It was found that:
* $^{35}\text{S}$ (Protein) located mainly in the virus envelope. (supernatant)
* $^{32}\text{P}$ (DNA) is mainly in the bacterial cell (pellet).

The results of this experiment clearly show that **DNA is the genetic material** that viruses inject into cells to create new versions of the virus, not protein.

**Autoradiography technique:** is a technique that uses photographic film or a phosphor screen to detect the location of radioactive substances. Used in many microbiological techniques such as:
* **Southern blot:** Detects a specific DNA sequence using a probe labeled with $^{32}\text{P}$ 
* **Northern blot:** Detects specific RNA.
* **Western blot:** Detects specific proteins (using $^{125}\text{I}$ -labeled antibody).

**Finding ages from carbon-14 (Radiocarbon Dating):** All living things take up carbon-14. Into the body in a constant ratio throughout life When an organism dies, it stops taking up new C-14 and existing C-14 begins to decay, with a half-life of approximately 5,730 years. By measuring the ratio of remaining C-14 to C-12, we can calculate the age of a fossil.


### 12.6.2 Sterilization with radiation (Radiation Sterilization)

High-energy gamma rays from sources such as **cobalt-60 ( $^{60}\text{Co}$ )** or **cesium-137 ( $^{137}\text{Cs}$ )** can damage microbial DNA both directly and indirectly. This causes cells to be unable to repair themselves or divide and eventually die [13].

This process is called **Cold Sterilization** because the temperature of the product hardly rises at all. Ideal for:

* **Heat-sensitive medical equipment:** Such as plastic syringes, surgical gloves, intravenous infusion sets, implants
* **Food Irradiation:** To extend shelf life and destroy germs that may be contaminated, such as *Salmonella* in chicken meat, *E. coli* O157:H7 in ground beef, *Listeria monocytogenes* in ready-to-eat food. without causing the food to become radioactive
* **Pest control:** Uses low doses of radiation to sterilize insects in fruits and grains.

**Amount of radiation used for sterilization:**

| Usage | Radiation dose (kGy) | Purpose |
|----------|:------:|---------|
| Inhibits germination | 0.05 - 0.15 | Onions, potatoes |
| Eliminate insects | 0.15 - 0.75 | Fruits, grains |
| Delayed ripening | 0.5 - 1.0 | Tropical fruits |
| Reduce disease-causing microorganisms | 1.0 - 7.0 | Meat, seafood |
| commercially unleavened | 10 - 50 | spices, dry food |
| Medically sterile | 25 - 50 | Medical equipment |


### 12.6.3 Medical imaging using nuclear techniques

**PET Scan (Positron Emission Tomography):** Uses radiopharmaceuticals that decay $\beta^+$ such as $^{18}\text{F}$ -FDG (fluorodeoxyglucose), which is glucose labeled with fluorine-18. When injected into the body Cells with a high metabolism (such as cancer cells) absorb a lot of FDG. When $^{18}\text{F}$ decays, they release positrons that collide with electrons. **Pair Annihilation** emits two gamma rays in opposite directions (180°). The detector records these gamma rays and creates a 3D image of the FDG deposition location.

**SPECT (Single Photon Emission Computed Tomography):** uses radiopharmaceuticals that directly release gamma rays, such as technetium-99m (⁹⁹ᵐTc), which have a short half-life (6 hours) and are therefore safe for patients.


### 12.6.4 Application in daily life

* **Smoke Detector:** Uses americium-241 ( $^{241}\text{Am}$ ) to emit alpha radiation to make the air in the detector room electrically conductive. When smoke enters, it blocks the electrical current, causing the alarm to sound.
* **Structural inspection (Industrial Radiography):** uses gamma rays from iridium-192. or cobalt-60 To inspect welds and cracks in oil pipelines, bridges, and buildings.
* **Thickness and density measurement:** Radiation is used for quality control in the paper, plastic, and metal industries.

---

## 12.7 Artificial intelligence, digital and IoT with nuclear physics and radiation safety management.

The management and control of radioactive substances is the cornerstone of physical and engineering safety. It defines the scope of nuclear research operations and especially in the field of microbiology. Working with radioactive substances requires an extremely strict and precise control system. To reduce the risk of contamination and radiation exposure to living things and the environment. The application of principles of nuclear physics is therefore essential in designing measures to prevent and reduce biological effects. This is a basic requirement for high-level biological operations.

In the present era Integration of digital technology In particular, the Internet of Things (IoT) and artificial intelligence (AI) have brought innovations in effective radiation safety management. These technologies enable the continuous collection, analysis, and monitoring of radiation exposure data in real-time, which is far superior to traditional control methods. AI can be used to create predictive modeling to predict the spread of contaminants. and improve management protocols to ensure maximum accuracy. IoT also helps in tracking the status of equipment and the operating environment. This makes it possible to monitor and respond to abnormal events in a timely manner. This raises safety standards to meet strict scientific control principles.

Integrating digital technologies into microbiology research opens up new opportunities to increase efficiency and safety in biomedical and environmental studies, for example in the analysis of radioactive contamination in biological samples. or tracking microbial growth processes under controlled radiation conditions, AI systems can help process these complex data. To identify risk patterns and improve experimental design to ensure accuracy and reduce unnecessary radiation exposure. This promotes microbiological research to be carried out safely and efficiently in the context of modern digital technology.

### AI analysis add-on
As a professor of physics and mathematics specializing in Digital Microbiology, I design computational examples and challenges that connect physics and mathematics principles with the application of digital technology and AI in microbiology laboratories.

---

## 1. Detailed calculation example (Solved Advanced Example)

**Topic:** Calculating the rate of radioactive decay and its impact on biomass processing in a bioreactor.

**Situation:**
The laboratory uses radioactive isotopes. ${ }^{137}\text{Cs}$ in media sterilization before culturing bacteria. To control the amount of radiation remaining in the culture. This calculation estimates the rate of radiation decay and the amount of radiation entering the system. Taking into account the flow rate of the liquid

**Required information:**
1. Initial mass of radioactive substance ( $m_0$ ): $50 \text{ g}$ 
2. Half life of ${ }^{137}\text{Cs}$ ( $T_{1/2}$ ): $30.17 \text{ ปี}$ (used for hypothesis calculations)
3. Flow rate of culture nutrients ( $Q$ ): $5 \text{ L/min}$ 
4. Mass density of radioactive substances in the initial liquid ( $C_0$ ): $1.0 \text{ Bq/L}$ (Beckerel)
5. Volume of sterilized culture medium ( $V$ ): $10 \text{ L}$ 

**Question:**
Calculate the average amount of radiation passing through the system per minute. and the amount of radioactive substances remaining after complete disinfection. $30 \text{ วัน}$ 

**How to do it:**

**Step 1: Calculate the decay rate ( $\lambda$ )**
The decay rate ( $\lambda$ ) is calculated from the formula:
 $$\lambda = \frac{\ln(2)}{T_{1/2}}$$ 
 $$\lambda = \frac{0.693}{30.17 \text{ ปี}}$$ 
Convert $T_{1/2}$ to day units: $30.17 \text{ ปี} \times 365.25 \text{ วัน/ปี} \approx 10911 \text{ วัน}$ 
 $$\lambda = \frac{0.693}{10911} \approx 6.35 \times 10^{-5} \text{ วัน}^{-1}$$ 

**Step 2: Calculate the amount of radioactive material remaining after the time. $t$ **
The decomposition formula is:
 $$N(t) = N_0 e^{-\lambda t}$$ 
where $t = 30 \text{ วัน}$ 
 $$N(30) = 50 \text{ g} \times e^{-(6.35 \times 10^{-5} \text{ วัน}^{-1} \times 30 \text{ วัน})}$$ 
 $$N(30) = 50 \text{ g} \times e^{-0.001905}$$ 
 $$N(30) \approx 50 \text{ g} \times 0.998095$$ 
 $$N(30) \approx 49.90475 \text{ g}$$ 
*Note: Due to the very long half-life The change in mass is therefore very small*

**Step 3: Calculate the flow rate of radiation passing through the system per minute**
Radiation flow rate (Dose Rate) is calculated from the nutrient flow rate and the remaining radiation dose:
 $$\text{Dose Rate} = \frac{N(t) \times Q}{V}$$ 
 $$\text{Dose Rate} = \frac{49.90475 \text{ g} \times (5 \text{ L/min})}{10 \text{ L}}$$ 
 $$\text{Dose Rate} = 24.952 \text{ Bq/min}$$ 

**Answer:**
1. **Amount of radioactive material remaining after 30 days:** $49.90475 \text{ g}$ 
2. **Average flow rate of radiation passing through the system per minute:** $24.952 \text{ Bq/min}$ 

---

## 2. 2 PBL (Problem-Based Learning) challenge questions

These problems are designed to enable students to use their knowledge of physics. (heat transfer, decomposition), mathematics (modelling), and AI (sensor data processing) to solve problems in the context of a microbiology laboratory.

### Challenge 1: Improving culture efficiency by controlling temperature and flow rate (IoT & Physics)

**Situation:**
The students were assigned to design a system to control the temperature and flow rate of the culture medium in a bioreactor to allow bacterial growth. $E. coli$ is most efficient. with energy limitations

**Sensor data (fictitious):**
* Target temperature ( $T_{\text{setpoint}}$ ): $37.0 \pm 0.5^\circ \text{C}$ 
* Flow rate of culture medium ( $Q$ ): $8 \text{ L/min}$ 
* Reactor heat transfer data ( $U$ ): $500 \text{ W/m}^2\cdot\text{K}$ 
* Heat release of solution ( $Q_{\text{reaction}}$ ): varies with the growth rate of cells ( $\mu$ ) and biomass ( $X$ ).

**Question:**
1. **Physical Model:** Create a mathematical model that describes the energy balance in the reactor. By considering both heat transfer from the system to the environment. and energy changes resulting from biological reactions. (cell metabolism)
2. **IoT Application:** Proposes guidelines for using IoT sensors to measure temperature and pressure in real time. and uses PID (Proportional-Integral-Derivative) control principles to control pumps and heaters. to maintain a constant temperature and reduce energy use as much as possible
3. **AI Analysis:** If the system detects that the cell growth rate ( $\mu$ ) begins to decrease rapidly. (Indicating the occurrence of stress.) Design an AI algorithm that uses sensor data (temperature, $\text{pH}$ , $\text{DO}$ ) to predict whether this change is due to malnutrition, contamination, or thermodynamic abnormalities. and recommend appropriate adjustments to culture parameters.

### Challenge 2: Assessing risk and contamination rates using Machine Learning (AI & Microbiology)

**Situation:**
Laboratories grow microorganisms that are highly sensitive to contamination. Using IoT systems to capture continuous environmental data is essential. To reduce risk and increase response speed

**Available information:**
* Sensor data from IoT (Temperature, pH, Dissolved Oxygen (DO), Flow Rate)
* Culture results data (Growth Curve Data, Colony Forming Units (CFU) count)
* Historical Contamination Logs

**Question:**
1. **Risk Modeling:** Use Machine Learning (such as Random Forest or LSTM) to create a contamination risk prediction model ( $P_{\text{contam}}$ ) by feeding it real-time sensor data and historical data to identify "critical conditions" that will lead to contamination within the next 6 hours.
2. **Data management:** Explain why combining physical data (such as rapid temperature changes) with microbiological data (such as changes in $\text{CFU}$ ) is therefore important to the AI's decision in alerting (Anomaly Detection).
3. **AI Decision:** If the AI predicts a high risk ( $P_{\text{contam}} > 0.8$ ), what steps will students propose for the laboratory to take (Action Plan)? It is based on an understanding of physics and microbiology (e.g. flow reduction, temperature adjustment) to control the spread of contamination most effectively.

### 12.7.1 AI in radiotherapy planning

in cancer treatment with radiation The goal is to deliver the maximum amount of radiation to the cancer with minimal impact on surrounding normal tissue. AI can:
* Analyze CT scan, MRI and PET scan images to accurately determine the extent of the tumor.
* Create radiation plans from multiple directions (Intensity-Modulated Radiation Therapy, IMRT) that is complex quickly
* Adjust the treatment plan in real time according to changes in the tumor (Adaptive Radiation Therapy)
* Predict potential side effects for each patient.


### 12.7.2 AI in tracking and managing radioactive waste

AI systems can:
* Track the amount and decay of various isotopes. in radioactive waste precisely
* Plan safe and compliant storage and disposal.
* Predict the lifespan of radioactive waste containers.
* Simulate the spread of radioactive substances in the event of an accident.


### 12.7.3 IoT and AI technologies in anomaly detection and safety

* **Smart Dosimeters (IoT):** Internet-connected digital personal dosimeters (IoT) send real-time cumulative dose data to the cloud if the dose is nearing the limit. The system will immediately notify you via an application on your smartphone.
* **AI-based Shielding Design & Monitoring:** Using AI (Machine Learning) to simulate radiation scattering behavior (Monte Carlo simulations) to design a shielding wall in the laboratory for maximum efficiency, and using AI to analyze data from IoT sensors around the laboratory to detect abnormalities or radiation leaks faster than humans.
* **Robotic Teleoperation & Automated Hot Cells:** Using remote-controlled robots via high-speed networks (5G/6G) or Autonomous Robots to handle high-concentration radioactive substances. or the cultivation of dangerous microorganisms that have been irradiated To reduce the risk of humans being exposed to radiation and germs.
* **Digital Twin for Irradiation Facilities:** Creation of a digital twin (Digital Twin) of the irradiation plant. This simulates the entire real environment on the computer. This makes it possible to test and optimize the irradiation process (Dose mapping) for new microbiological products. without stopping the actual production line Save time and reduce mistakes.
* Use Computer Vision to check that personnel are wearing complete radiation protection equipment before entering the controlled area.


### 12.7.4 AI in the discovery of new radioisotopes for medicine

* Use Machine Learning to predict the properties of isotopes that have never been synthesized.
* Find isotopes with the right half-life and radiation type for diagnosing or treating a specific disease.
* Design radiopharmaceuticals (radiopharmaceuticals) that are highly specific to target cells


### 12.7.5 Python code example: Simulating radioactive decay.

 ```python
import numpy as np
import matplotlib.pyplot as plt

def radioactive_decay(N0, half_life, total_time, dt=0.1):
 """จำลองการสลายตัวของสารกัมมันตรังสี"""
 decay_constant = np.log(2) / half_life
 times = np.arange(0, total_time, dt)
 # สมการเชิงวิเคราะห์
 N_analytical = N0 * np.exp(-decay_constant * times)
 # จำลองแบบ Monte Carlo (สำหรับจำนวนน้อย)
 N_monte_carlo = [N0]
 N_current = N0
 for t in times[1:]:
 prob_decay = 1 - np.exp(-decay_constant * dt)
 decayed = np.random.binomial(int(N_current), prob_decay)
 N_current = max(0, N_current - decayed)
 N_monte_carlo.append(N_current)
 return times, N_analytical, N_monte_carlo

# จำลองการสลายตัวของ I-131 ($t_{1/2}$ = 8 วัน)
times, N_exact, N_mc = radioactive_decay(
 N0=1000, half_life=8, total_time=40
)

plt.figure(figsize=(10, 6))
plt.plot(times, N_exact, 'b-', label='สมการเชิงวิเคราะห์', linewidth=2)
plt.plot(times, N_mc, 'r.', alpha=0.3, label='Monte Carlo', markersize=2)
plt.axhline(y=500, color='g', linestyle='--', alpha=0.5, label='ครึ่งชีวิต')
plt.xlabel('เวลา (วัน)')
plt.ylabel('จำนวนนิวเคลียส')
plt.title('การสลายตัวของ I-131 ($t_{1/2}$ = 8 วัน)')
plt.legend()
plt.grid(True, alpha=0.3)
plt.savefig('decay_simulation.png', dpi=150)
plt.show()
print("AI สามารถใช้ข้อมูลการสลายตัวเพื่อทำนายปริมาณรังสีที่เหมาะสม")
``` 

---

## 12.8 Radiation Safety

Please attach any physics lectures you would like to see improved. So that I can continue to improve the content to have academic depth and connect it with modern microbiology research as accurately and accurately as possible. According to the role of Thai language experts and university professors

### AI analysis add-on
**1. Detailed calculation example (Solved Advanced Example)**

**Topic:** Analysis of nutrient diffusion and catalysis in a bioreactor system using the principles of mass transfer (Mass Transfer) and diffusion (Diffusion).

**Situation:**
The students measured the distribution of nutrients (Nutrient Concentration) inside the bioreactor while the microbial cells were growing. using non-intrusive measurement techniques (Non-invasive sensing) Data from measuring nutrient concentrations at various points. Inside the liquid there are differences. This calculation uses basic principles of Fick's Law of Diffusion and the diffusion equation.

**Required information:**
* Dimensions of the bioreactor (cylindrical): radius $R = 10 \text{ cm}$ 
* Flow rate of food entering (Flow Rate): $Q = 50 \text{ ml/min}$ 
* Difference in nutrient concentration at the surface (Surface Concentration Gradient): $\Delta C = 50 \text{ g/L}$ 
* Diffusion coefficient of nutrients in the culture medium ( $D$ ): $D = 5.0 \times 10^{-6} \text{ m}^2/\text{s}$ 
* Thickness of the culture medium layer ( $L$ ): $L = 5 \text{ cm} = 0.05 \text{ m}$ 

**Question:**
Calculate the rate of nutrient diffusion ( $J$ ) at the surface of the bioreactor and estimate the time required to distribute the nutrients evenly within the system. (estimated from basic differential mathematical equations)

**How to do it (Solution):**

**Step 1: Calculate the surface area (Area of Diffusion)**
Because it is a cylindrical system The surface area over which nutrients will diffuse is the cross-sectional area of the bioreactor:
 $$A = \pi R^2$$ 
 $$A = \pi (10 \text{ cm})^2 = 100\pi \text{ cm}^2 \approx 314.16 \text{ cm}^2$$ 
Convert to standard units: $A = 0.031416 \text{ m}^2$ 

**Step 2: Calculate the diffusion rate (Flux, $J$ ) using Fick's First Law**
Fick's First Law formula for diffusion flow rate is:
 $$J = -D \frac{dC}{dx}$$ 
In the case where the difference in concentration ( $\Delta C$ ) and distance ( $L$ ) is relatively constant. We can estimate the average diffusion rate ( $J$ ) at the surface as follows:
 $$J \approx \frac{\Delta C}{L}$$ 
*Note: In the context of this system More complex calculations use spatial diffusion equations*.

**Calculation $J$ (mass flow rate per area):**
 $$J = \frac{50 \text{ g/L}}{0.05 \text{ m}} = 1000 \text{ g/m}^2$$ 
or
 $$J = \frac{50 \text{ g/L}}{0.05 \text{ m}} \times \frac{1000 \text{ L}}{1 \text{ m}^3} \quad \text{(ปรับหน่วยเพื่อให้สอดคล้องกับมวลต่อพื้นที่)}$$ 
(due to $1 \text{ L} = 0.001 \text{ m}^3$ )
 $$J = \frac{50 \text{ g/L}}{0.05 \text{ m}} = 1000 \text{ g/m}^2$$ 
The mass flow rate per surface area is $1000 \text{ g/m}^2$ .

**Step 3: Estimate the time it takes for nutrients to distribute (Time for Diffusion)**
The even distribution of nutrients depends on the diffusion rate and size of the system. Using the concept of time related to the rate of diffusion:
 $$t \approx \frac{L^2}{2D}$$ 
We use the distance that nutrients must travel from the surface to the center (assuming $L=0.05 \text{ m}$ ):
 $$t = \frac{(0.05 \text{ m})^2}{2 \times (5.0 \times 10^{-6} \text{ m}^2/\text{s})}$$ 
 $$t = \frac{0.0025 \text{ m}^2}{1.0 \times 10^{-5} \text{ m}^2/\text{s}}$$ 
 $$t = 250 \text{ วินาที}$$ 

**Summary of calculation results:**
This Bioreactor system requires approximately 250 seconds (approximately 4 minutes 10 seconds) to achieve an even distribution of nutrients throughout the volume. (depending on the internal flow rate), which is an important factor in controlling microbial growth.

---

**2. 2 PBL (Problem-Based Learning) challenge questions for students**

### Challenge 1: Creating an AI model to control the flow rate according to changes in cell density (AI-Driven Flow Control)

**Context:**
The laboratory uses a bioreactor to grow bacteria. and want to maximize production Controlling the flow rate of the food (Flow Rate) is very important to maintaining the conditions of cell diffusion and growth.

**Question:**
Students will design and build a machine learning model that uses real-time data from Cell Density Sensor and Temperature Sensor to predict and adjust the flow rate of the bioreactor with the objective of maintaining the optimal nutrient diffusion rate (Optimal Mass Transfer) and preventing waste accumulation.

**What must be done:**
1. Identify the appropriate Input Variables and Output Variables for modeling.
2. Design the architecture of the AI model (e.g. using Recurrent Neural Network or Reinforcement Learning).
3. Define the loss function (Loss Function) so that the model can learn to adjust the flow rate to achieve maximum production under the physical limitations of diffusion and growth.
4. Simulation to show how adjusting the Flow Rate according to AI recommendations affects the uniformity of nutrient diffusion within the system.

**Emphasis on skills:** Integration of system physics (Mass Transfer), data analysis (Data Analysis), and application of AI to control biological systems.

---

### Challenge 2: Optimizing the design of heat transfer systems to control cell growth (Thermal Management and Growth Optimization)

**Context:**
Microbial growth depends on precise temperature control. Heat loss and uneven temperature distribution within the bioreactor impede proper growth.

**Question:**
Have students analyze thermal dynamics and design a thermal control strategy for a small bioreactor by considering the principles of heat transfer physics.

**What must be done:**
1. Use heat transfer equations (such as the energy and specific heat equations) to model the relationship between outside temperature. food flow rate and the internal temperature of the liquid (Internal Temperature)
2. Set mathematical limits. (Constraints) of the system that must be taken into account (such as acceptable temperature $\pm 0.5^\circ \text{C}$ )
3. Propose guidelines for designing heating/cooling systems. (Heating/Cooling System Design) that is most effective in maintaining the desired temperature. It uses mathematical calculations to determine the size and location of the Heat Exchanger or PID control system.
4. Compare the simulation results of the redesigned system with the static control system. (Steady-State Control) to demonstrate the increase in efficiency in controlling cell growth.

**Emphasis on Skills:** Fluid Dynamics, Thermal Mechanics (Thermodynamics), Control Systems Design, and Engineering Problem Solving

### 12.8.1 Principles of ALARA radiation protection

**ALARA (As Low As Reasonably Achievable)** is a basic principle in radiation protection. This means exposure to as little radiation as is reasonably possible. There are three main factors:

**1. Time:** Reduce the amount of time exposed to radiation to a minimum. The amount of radiation received is directly proportional to the time of exposure.

**2. Distance:** Increase the distance from the radiation source as much as possible. Radiation intensity decreases according to the Inverse Square Law:

> **I $_{1}$ /I $_{2}$ = (d $_{2}$ /d $_{1}$ )²**

Example: If the distance is doubled, the radiation intensity will decrease to 1/4.

**3. Shielding:** Use shielding materials appropriate to the type of radiation:
* Alpha rays: paper or skin
* Beta radiation: aluminum or plastic sheets (use low atomic number materials to reduce Bremsstrahlung)
* Gamma rays: lead, concrete or steel.
* Neutron: Water, paraffin, or concrete containing boron.


### 12.8.2 Working with radioactive substances in the microbiology laboratory.

in microbiology laboratories where radioactive substances are used The rules must be strictly followed:

* Wear a gown, gloves and protective glasses at all times.
* Use appropriate shielding such as lead screens for $^{32}\text{P}$ 
* Always wear a personal radiation meter (dosimeter badge)
* Regularly measure radiation contamination on work surfaces.
* Strictly separate radioactive waste from general waste.
* Record the amount of radioactive materials used and discarded in detail.

---

## 12.9 Applied Physics Tri-Integration: Microbiology, Environment, and Home Economics (Applied Physics Tri-Integration)
Radioactivity and Nuclear Physics (Radioactivity and Nuclear Physics) examines atomic level behavior for applications to extend product life and monitor environmental dynamics.

### Applications in microbiology (Microbiology Application)
Using natural radioisotopes to determine the direction of organic growth and extraction research with radiotracer identification technology. (radiolabeling)

### Applications in environmental science (Environmental Science Application)
Application of tracer isotopes (environmental tracers) such as carbon-14 ( $^{14}C$ ) or tritium ( $^3H$ ) in hydrology systems to analyze the flow direction, speed, and amount of circulation in deep underground groundwater sources.

### Home Economics Application
Extending the shelf life of food through the process of food irradiation using high-energy gamma rays from the isotope source cobalt-60 ( $^{60}Co$ ) or cesium-137 ( $^{137}Cs$ ) to inhibit the germination and destruction of pathogenic microorganisms without reducing nutritional value.

### AI analysis add-on
Under the in-depth teaching of Dr. Cheeva Thasana, we present the following questions and detailed answers:

## 1. Detailed calculation example (Solved Advanced Example)

Example 12.3 The radioisotope cobalt-60 ( $^{60}Co$ ) used as a radiation source in an industrial food preservation irradiation plant. It has a half-life of 5.27 years. If the initial stockpile contains 400.0 microcuries of cobalt-60 radiation ( $\mu\text{Ci}$ ), calculate the amount of radiation remaining after 15.81 years.

How to do it from the law of radioactive decay. The amount of radioactive substance remaining ( $N(t)$ ) is calculated from
 $$N(t) = N_0 \left(\frac{1}{2}\right)^{t/T_{1/2}} \quad\quad\quad\quad (12.17)$$ 
 where $N_0$ is the initial dose, $t$ is the decay time, and $T_{1/2}$ is the half-life of the element.
 Substitute the values $N_0 = 400.0 \text{ }\mu\text{Ci}$ , $t = 15.81 \text{ years}$ and $T_{1/2} = 5.27 \text{ years}$ into the equation.
 Calculate the half-life time ratio.
 $$n = \frac{t}{T_{1/2}} = \frac{15.81}{5.27} = 3.0$$ 
 Substitute the values into the remaining quantity equation to get
 $$N(15.81) = 400.0 \times \left(\frac{1}{2}\right)^3 = 400.0 \times \frac{1}{8} = 50.0 \text{ }\mu\text{Ci}$$ 
 that is, the amount of cobalt-60 radiation Remaining after 15.81 years is equal to 50.0 microcuries.

## 2. 2 PBL (Problem-Based Learning) challenge questions

### Challenge 1: Using tritium isotope data to estimate the flow rate of environmental groundwater layers.
**Situation:** Hydrologists found fluctuations in groundwater pollution. Therefore, groundwater samples were collected to determine the intensity of the tritium isotope ($^3H$, half-life 12.3 years). 
**Task:** Have students calculate the age of a sample of groundwater if it is found that there is only a small amount of tritium remaining. $12.5\%$ of the reference tritium content in external surface water.

### Challenge 2: Calculating the cumulative radiation dose and safe sterilization time for irradiating stretchable food film.
**Situation:** An agricultural produce processing cooperative wants to irradiate canned bamboo shoots to eliminate spores of the bacteria *Clostridium botulinum*. 
**Task:** Have students estimate the duration of gamma irradiation from cobalt-60. appropriate so that the cumulative radiation dose passes the critical level. $10 \text{ kGy}$ for maximum safety of consumers.


## 12.10 Exercises at the end of the chapter

Please submit the original physics lecture content that you would like to improve.

Once the content has been received I will continue to improve it to have academic depth (Academic Depth) by emphasizing the use of elegant language in the style of a university professor. and establish clear links between physics principles and microbiological phenomena and modern microbiology research.

### AI analysis add-on
**1. Detailed calculation example (Solved Advanced Example)**

**Topic:** Thermal and Flow Rate Calculation in Micro-Culture Systems (Thermal and Flow Rate Calculation in Micro-Culture Systems)

**Situation:**
Students analyze bacterial growth in a small bioreactor system with the goal of maintaining a constant temperature. $37.0^{\circ}\text{C}$ and maintain the flow rate of the culture medium (Feeding Rate) at $5.0 \text{ ml/min}$

The system has the following features:
* Volume of culture medium ( $V$ ): $100 \text{ ml}$ 
* Initial temperature ( $T_{\text{initial}}$ ): $25.0^{\circ}\text{C}$ 
* Target temperature ( $T_{\text{target}}$ ): $37.0^{\circ}\text{C}$ 
* Mass density of the culture medium ( $\rho$ ): $1.02 \text{ g/ml}$ 
* Specific heat capacity of the culture medium ( $C_p$ ): $4.18 \text{ J/g}\cdot^{\circ}\text{C}$ 
* Flow rate of culture medium ( $Q$ ): $5.0 \text{ ml/min}$ 
* Assume that the total heat loss per unit time ( $H_{\text{loss}}$ ) due to heat transfer with surrounding containers and biological processes is equal to $0.5 \text{ W}$ (Watts)

**Question:**
Calculate the rate of increase in heat energy required to reach the temperature of the culture medium. $37.0^{\circ}\text{C}$ and calculate the approximate temperature the system will maintain over time. $10$ minutes

**How to do it (Solution):**

**Step 1: Calculate the mass of the culture medium ( $m$ )**
 $$m = V \times \rho$$ 
 $$m = 100 \text{ ml} \times 1.02 \text{ g/ml}$$ 
 $$m = 102 \text{ g}$$ 

**Step 2: Calculate the heat energy required to raise the temperature ( $\Delta Q$ )**
The required thermal energy is calculated from the formula: $\Delta Q = m \cdot C_p \cdot \Delta T$. 
where $\Delta T = T_{\text{target}} - T_{\text{initial}} = 37.0^{\circ}\text{C} - 25.0^{\circ}\text{C} = 12.0^{\circ}\text{C}$ 
 $$\Delta Q = 102 \text{ g} \times 4.18 \text{ J/g}\cdot^{\circ}\text{C} \times 12.0^{\circ}\text{C}$$ 
 $$\Delta Q = 5176.64 \text{ J}$$ 

**Step 3: Calculate the time it takes to reach the target temperature ( $\Delta t$ ) (assuming that the rate of thermal energy gain is the rate of energy flow)**
This is because we do not know the exact rate of heat transfer from the pump. We will calculate the rate of heat transfer that can occur per minute. And using the assumption that the system takes time to adjust to temperature:
Required heat transfer rate ( $P_{\text{required}}$ ) = $\frac{\Delta Q}{\Delta t}$ 
Assume that the system takes time $t$ minutes
Required heat transfer rate per minute:
 $$P_{\text{required}} = \frac{5176.64 \text{ J}}{t \text{ min}}$$

**Step 4: Calculate the approximate temperature the system will maintain over time. $10$ minutes**
The rate of heat energy lost combined with the increase in temperature in $10$ minutes:
Thermal energy lost (Loss) in $10$ minutes:
 $$E_{\text{loss}} = H_{\text{loss}} \times t$$ 
 $$E_{\text{loss}} = 0.5 \text{ W} \times (10 \text{ min} \times 60 \text{ s/min}) = 0.5 \text{ W} \times 600 \text{ s} = 300 \text{ J}$$ 

The additional thermal energy due to the process:
Because we want the temperature to reach $37.0^{\circ}\text{C}$ at the specified time. And we know that the temperature increase must be equal to $\Delta Q$ 

**Stability analysis:**
If we assume that the system controls the temperature completely. (There is no heat loss.) The temperature increases according to the required heat transfer rate per minute.
Average heat transfer rate per minute:
 $$R_{\text{heat}} = \frac{\Delta Q}{t} = \frac{5176.64 \text{ J}}{10 \text{ min}} = 517.664 \text{ J/min}$$ 
Convert to watts: $517.664 \text{ J/min} / 60 \text{ s/min} \approx 8.63 \text{ W}$ 

When the required heat transfer rate (8.63 W) is higher than the system heat loss rate (0.5 W), the temperature can be stabilized.

**Summary of results:**
Because the required heat transfer rate ( $8.63 \text{ W}$ ) is higher than the heat loss rate ( $0.5 \text{ W}$ ), the system can maintain a constant temperature. The approximate temperature that the system can maintain is $37.0^{\circ}\text{C}$ (When the temperature control system is tuned to compensate for the difference in heat energy)

***

**2. 2 PBL (Problem-Based Learning) challenge questions**

**Problem 1: Modeling and Prediction Accuracy of Data (Modeling and Prediction Accuracy)**

**Context:** The research team is using Digital Microscopy and AI to estimate cell density and average cell size in cultures.
**Available information:**
1. Image data processed with AI
2. Information on the flow of the culture medium (Flow Rate, $Q$ )
3. Culture temperature (Temperature, $T$ )
4. Cell size measured from the image ( $D_{\text{measured}}$ )
5. Physical parameters measured by the sensor (e.g. actual flow rate, measured temperature)

**Mission:**
1. **Create a relationship model:** Have students develop a mathematical model (such as a linear regression equation or a Machine Learning Model) to study the relationship between temperature ( $T$ ) and the average size of the measured cells ( $D_{\text{measured}}$ ).
2. **Analysis of discrepancies:** Use real recorded laboratory data (Data Set) to evaluate the accuracy of the generated model (e.g. calculate $R^2$ and Error Margin values).
3. **Process Improvement:** Students are asked to suggest ways to use culture medium flow data ( $Q$ ) and AI data to improve the model to more accurately predict cell size under different culture conditions.

**Challenge Questions:**
If the model accuracy data is lower $0.90$ What steps should the research team take to improve control of physical factors? (temperature and flow rate) to achieve the highest quality cell yield?

---

**Problem 2: Improving the efficiency of the temperature control system and liquid flow system. (Optimization of Thermal and Fluid Flow Control System)**

**Context:** A laboratory wants to design a Digital Bioreactor system that can precisely control both the temperature and flow rate of the culture medium. To achieve optimal bacterial growth (Optimal Growth Condition)
**Restrictions:**
1. The system must maintain a constant temperature at $37.0^{\circ}\text{C} \pm 0.1^{\circ}\text{C}$ 
2. The system must be able to control the flow rate of the culture medium ( $Q$ ) within the range. $4.5 \text{ ml/min}$ to $5.5 \text{ ml/min}$ 
3. There is a heat loss arising from the transfer of the system ( $H_{\text{loss}}$ ) that varies with the volume of the culture medium ( $V$ ) and the temperature of the environment ( $T_{\text{ambient}}$ ).
**Mission:**
1. **Control modeling:** Have students build differential physics models. (Differential Equation Model) that describes the dynamics of heat and fluid flow within the Bioreactor.
2. **Simulation (Simulation):** Use the created model to simulate a situation where the system is exposed to temperature fluctuations and flow rates changing simultaneously.
3. **Control Solution Proposal:** Proposes the design of a control algorithm (Control Algorithm) that uses AI/Machine Learning techniques to process sensor data (Input Data) and adjust the operation of pumps and heaters (Output Control) so that the system can maintain the desired cultivation conditions as stably as possible.

**Challenge Questions:**
Design a Smart Control Architecture that can handle uncertainties in physics and biology. This ensures that cells grow in the optimum state by minimizing fluctuations in temperature and flow rate.

### Exercises according to OBE guidelines

**Expected learning outcomes:** Students will be able to explain the principles of radioactivity. Calculate the amount of radioactive substances and can evaluate applications and risks in microbiology

**Part 1: Knowledge and Understanding**

1. Explain the difference between atomic number (Z), mass number (A) and isotopes and give an example of an important carbon isotope in microbiology.
2. Compare the properties of alpha, beta, and gamma radiation in terms of: composition, charge, mass, penetrating power. ionizing power and shielding materials
3. Explain the meaning of "Nuclear binding energy" and "mass depletion fraction" and explains why iron-56 Therefore, it is the most stable nucleus.

**Part 2: Calculations**

4. The isotope iodine-131 ( $^{131}\text{I}$ ) decays to beta radiation and has a half-life of 8.02 days.
 (a) If the hospital receives If you take 100 milligrams of $^{131}\text{I}$, how many milligrams of $^{131}\text{I}$ will remain after 24 days?
 (b) Write the decomposition equation for $^{131}\text{I}$ and identify what element the daughter nucleus is.
 (c) Calculate the decay constant ( $\lambda$ ) of $^{131}\text{I}$ in days $^{-1}$ . 

5. Researchers used $^{32}\text{P}$ ( $t_{1/2}$ = 14.3 days) in a Southern blot experiment, starting with an activity of 10 mCi.
 (a) After 42.9 days, how much activity will remain?
 (b) How long must one wait before only 1% of the initial activity remains?

6. In a pulse-chase experiment, researchers used $^{3}\text{H}$ -thymidine ( $t_{1/2}$ = 12.3 years) to label bacterial DNA. If starting with 50 $\mu$ Ci, how much activity would be left after 2 years?

**Part 3: Analysis and Application**

7. Describe the Hershey and Chase experiment in detail, including:
 (a) Reason for choosing to use $^{32}\text{P}$ and $^{35}\text{S}$ 
 (b) Experimental procedure
 (c) Experimental results and conclusions
 (d) Why is this experiment considered strong evidence that DNA is genetic material?

8. Compare the mechanism of microbial destruction between steam sterilization (Autoclave, 121°C, 15 minutes) and gamma irradiation (25 kGy) in terms of:
 (a) Mechanism of cell destruction
 (b) Efficiency in destroying spores
 (c) Effects on sterilized materials.
 (d) Advantages and limitations of each method.

9. Explain why *Deinococcus radiodurans* is 1,000 times more resistant to radiation than *E. coli* and how its DNA repair mechanism is important for space research.

10. Describe the working principle of a PET scan and how the technique can be used to study bacterial infections in the body.


### Skills training according to STEAM Education guidelines

**Activity 1: Simulate decay and half-life with M&Ms**

* **Science & Math:** Have students use one large bag of chocolate M&Ms (about 200) to represent the starting number of radioactive nuclei. Pour all of the M&Ms into the tray. Tablets with the letter "m" facing up are considered. Pellets without the letter "m" are considered "not yet disintegrated" and removed from the tray. Record the number of tablets remaining in each round. Repeat until it's all gone.
* **Technology:** Use spreadsheet (Excel/Google Sheets) to record data and plot graphs. Or write a Python program to simulate this experiment with a Monte Carlo simulation.
* **Engineering:** Designed a device that helps pour and count M&Ms efficiently.
* **Art:** Create a beautiful infographic to explain the concepts of exponential decay and half-life in an easy-to-understand way for the general public.
* **Math:** Calculate the half-life from the data obtained. Compare with the theoretical value (0.5) and analyze why the experimental value may differ from the theoretical value.

**Activity 2: Create a 3D model of the nucleus**

* **Science:** Study the structure of the nuclei of various elements. Important in biology (H, C, N, O, P, S)
* **Technology:** Use 3D modeling software (e.g. Tinkercad, Blender) to model the nucleus.
* **Art:** Design different colors and shapes for protons and neutrons. Make it beautiful and easy to understand.
* **Math:** Calculate the binding energy per nucleon of each nucleus.


### Exercises according to PBL guidelines

**Problem situation 1: Food poisoning outbreak**

There is a nationwide outbreak of food poisoning linked to the consumption of salad greens contaminated with *E. coli* O157:H7. Your company is a major producer of bagged salad greens. and is considering using low-dose gamma irradiation technology (up to 1 kGy) to destroy pathogens and increase product safety.

* **Leading question:**
 1. How would you design an experiment to find the lowest dose of radiation that can reduce the number of *E. coli* O157:H7 bacteria on lettuce leaves by 99.999% (5-log reduction)?
 2. There is concern that irradiation may destroy vitamins and nutrients in vegetables. How would you assess these impacts?
 3. How do you communicate with consumers about the safety of irradiated food?
 4. You will use the AI ​​system for traceability. (Traceability) of the product?

**Problem situation 2: Radioactive waste management in the laboratory**

Your microbiology lab uses various radioactive isotopes ( $^{3}\text{H}$ , $^{14}\text{C}$ , $^{32}\text{P}$ , $^{35}\text{S}$ , $^{125}\text{I}$ ) in its daily research. The laboratory director has tasked you with designing a radioactive waste management system that is efficient, safe, and compliant.

* **Leading question:**
 1. How would you classify radioactive waste? And how should each type be managed?
 2. For $^{32}\text{P}$ with a half-life of 14.3 days, how long will you store the radioactive waste before it can be disposed of as general waste? (Assume waiting until the activity drops to less than 0.1% of the initial value.)
 3. How would you design a system to record and track the use of radioactive substances? How can AI help in this area?
 4. If there is a spillage of the solution $^{32}\text{P}$ on your work desk, how will you proceed? Write the operating procedures (SOP) for this case.

---

## 12.10 Summary at the end of the chapter.

Improving content with an emphasis on academic depth and connections to modern microbiology.

---

In this lesson, we begin by exploring the foundations of nuclear physics and radioactivity. This is a field of great importance in understanding the basic structure of matter. and is an important gateway in applications to biological systems. At its core, nuclear physics is an understanding of the nucleus. It consists of protons and neutrons held together by the strong nuclear force. The instability of the nucleus leads to the phenomenon of isotopes. which are atoms of the same element that have different numbers of neutrons. This instability causes some isotopes to undergo radioactive decay. This is a mechanism by which energy is released in the form of radiation and particles.

Understanding the dynamics of decay is important for accurate measurement of radioactive materials. Especially the concept of half-life, which is a constant value unique to each isotope. It is used as an important tool for calculating decay rates and tracking the amount of radioactive material remaining. This is a basic principle used in the analysis and control of biological processes. There are three main forms of decay: alpha ( $\alpha$ ), beta ( $\beta$ ), and gamma ( $\gamma$ ) decay, each of which releases energy and has different penetrating powers. Studying these properties is essential for designing measurement and protection methods at the micromolecular level.

In the context of modern microbiology Radioactivity is widely used as an important tool in microbiological research and practice. Since sterilization (Sterilization) to medical imaging and substance tracking (Radiotracers) in advanced microbiology research, such as molecular imaging or studying the activity of enzymes in cells. Radiation can be used as an indicator or tracer to improve visualization and understanding of biochemical processes. In addition, radiological applications need to be guided by the highest safety principles, including the ALARA (As Low As Reasonably Achievable) principles, which focus on reducing radiation dose by controlling time, distance and shielding, and using AI (Artificial Intelligence) technology to increase the efficiency and safety of radioactive material handling. It combines physics with biological practices for safe and effective research.

### AI analysis add-on
As a professor of physics and mathematics with expertise in Digital Microbiology, I offer computational examples and challenges that connect nuclear physics principles with applications in microbiology laboratories and advanced data processing.

---

## 1. Detailed calculation example (Solved Advanced Example)

**Topic:** Calculating the amount of radioactive substances remaining and their application in tracking substances (Tracer Tracking) in cell culture.

**Situation:**
Microbiology researchers want to use radioactive isotopes. $\text{Carbon-14 } (\text{C-14})$ to monitor the growth of bacteria in culture media (Media) to evaluate the rate of cell division. Bacteria have a half-life ( $\text{T}_{1/2}$ ) of 5,730 years (standard value) in this experiment. The team started with radioactive material. $\text{C-14}$ 1000 grams and want to know how much $\text{C-14}$ remains after 10 years. And how will this calculation affect the safety of sample handling?

**Principles used:**
Exponential Decay using the half-life formula

**Related formulas:**
 $$N(t) = N_0 \cdot \left(\frac{1}{2}\right)^{\frac{t}{T_{1/2}}}$$ 
where:
* $N(t)$ = amount of radioactive material remaining after time $t$ 
* $N_0$ = Initial amount of radioactive material
* $t$ = Elapsed time (Unit is year)
* $T_{1/2}$ = half-life of isotope (Unit is year)

**Calculations:**

**Step 1: Set variable values**
* $N_0 = 1000 \text{ กรัม}$ 
* $T_{1/2} = 5730 \text{ ปี}$ 
* $t = 10 \text{ ปี}$ 

**Step 2: Calculate the number of half-lives elapsed**
 $$\frac{t}{T_{1/2}} = \frac{10}{5730} \approx 0.001745$$ 

**Step 3: Calculate the amount of radioactive material remaining ( $N(t)$ )**
 $$N(10) = 1000 \cdot \left(\frac{1}{2}\right)^{0.001745}$$ 

*Note: In physics and chemistry practice We can calculate it directly from the main formula:*
 $$N(t) = 1000 \cdot (0.5)^{\frac{10}{5730}}$$ 
 $$N(10) = 1000 \cdot (0.5)^{0.001745}$$ 
 $$N(10) \approx 1000 \cdot 0.99926$$ 
 $$N(10) \approx 999.26 \text{ กรัม}$$ 

**Results and interpretation:**

After 10 years, the amount of $\text{C-14}$ remaining is approx. $999.26$ grams

**Microbiological/Safety Analysis:**
Although the amount of radioactive material is only slightly reduced ( $0.74$ grams), in a laboratory context This calculation is extremely important. **Tracer Control** (Tracer Control) and **Safety Assessment** (Safety Assessment) If this radioactive substance is used to make sterilizers. (Sterilization) or waste disposal This decay calculation allows personnel to determine the duration and amount of shielding based on the **ALARA** (As Low As Reasonably Achievable) principle to reduce the amount of radiation received.

---

## 2. 2 PBL (Problem-Based Learning) challenge questions

These problems are designed to use students' knowledge of nuclear physics, computation, and information processing (AI) to solve problems in the context of a microbiology laboratory.

### Challenge 1: Improving sterility using AI and radiation calculations

**Context:** Microbiology laboratories must sterilize culture media with Gamma Irradiation to ensure that all bacteria are eliminated. Using the right amount of radiation is necessary to achieve maximum effectiveness without increasing the risk to personnel.

**Problem:**
The team wanted to design a sterilization protocol that used gamma radiation. $\gamma$ with the goal of reducing the amount of microorganisms that are resistant to radiation. (Radioresistant Bacteria) to be lower than $10^{-6}$ CFU/mL by taking into account the principles $\text{ALARA}$ and uses AI techniques to process measurement data.

**Challenge Questions:**

1. If you know that radiation The $\gamma$ used has a half-life ( $\text{T}_{1/2}$ ) suitable for sterilization of 30 minutes and the associated radiation decay rate is $\lambda = 0.005 \text{ hr}^{-1}$ (where $\lambda$ is the decay constant) Calculate how much radiation (Dose, in $\text{Gy}$ ) is required to reduce the number of bacteria to the desired threshold.
2. How will students use bacterial density measurement data obtained from sensors (Input Data) into AI models (such as Neural Network) so that AI can predict the "required dose" (Optimal Dose) that will reduce the number of microorganisms to reach the target? $10^{-6} \text{ CFU/mL}$ most accurately and explain the importance of the principles $\text{ALARA}$ to control AI input parameters

### Challenge 2: Analysis of flow dynamics of cells and tracer tracking (Flow Dynamics and Tracer Tracking)

**Context:** Researchers are studying the flow rate of microbial cells in a continuous flow culture system using radioactive tracers to measure the dynamics of bacterial population growth.

**Problem:**
This system has a medium flow rate ( $\text{Flow Rate}$ ) $F = 50 \text{ mL/min}$ and an initial tracer ( $\text{C-14}$ ) is fed at the concentration. $C_0 = 10^8 \text{ Bq/L}$ The system wants to track changes in the concentration of $\text{C-14}$ in the culture medium for $T = 60$ minutes to create a dataset for AI to predict cell proliferation rates.

**Challenge Questions:**

1. Calculate trace amount $\text{C-14}$ that passes through the system in 60 minutes (measured as $\text{Bq}$ ), assuming that the tracer decays exponentially with respect to the half-life of the respective isotope (assuming the $\text{T}_{1/2}$ of the tracer used is 1 hour).
2. Have students design a Data Processing Algorithm that uses AI to analyze concentration data. $\text{C-14}$ obtained from time-series data to predict cell proliferation (Growth Rate) over time $T$ and explains why combining nuclear physics (decay) with microbiological (growth) data helps AI models more accurately simulate biological systems.

---

### Chapter References

1. **Young, H. D., & Freedman, R. A.** (2020). *University Physics with Modern Physics* (15th ed.). Pearson. (Chapter 43-44: Nuclear Physics).
2. **Krane, K. S.** (1987). *Introductory Nuclear Physics*. Wiley. (The standard reference for nuclear theory).
3. **Hershey, A. D., & Chase, M.** (1952). Independent functions of viral protein and nucleic acid in growth of bacteriophage. *The Journal of General Physiology*, 36(1), 39-56.
4. **Zagorski, Z. P.** (2014). Radiation sterilization of medical devices. *Nukleonika*, 59(1), 3-9.
5. **International Commission on Radiological Protection.** (2007). The 2007 Recommendations of the International Commission on Radiological Protection. *ICRP Publication 103*.
6. **Mettler, F. A., & Guiberteau, M. J.** (2012). *Essentials of Nuclear Medicine Imaging*. Elsevier Health Sciences.
7. **IAEA.** (2018). *Radiation Protection and Safety of Radiation Sources: International Basic Safety Standards*. IAEA Safety Standards Series No. GSR Part 3.
8. **Esteva, A., et al.** (2019). A guide to deep learning in healthcare. *Nature Medicine*, 25(1), 24-29. (Context for AI in radiation safety).
# Appendix

## Appendix A: Important Physical Constants

| constant value | symbol | value | unit |
|----------|----------|-----|------|
| Speed of light in vacuum | c | 3.00 x 10^8 | m/s |
| Universal gravitational constant | G | 6.674 x 10^-11 | N m^2/kg^2 |
| Acceleration due to gravity | g | 9.81 | m/s^2 |
| Planck's constant | h | 6.626 x 10^-34 | J s |
| Boltzmann's constant | k_B | 1.381 x 10^-23 | J/K |
| Avogadro's constant | N_A | 6.022 x 10^23 | mol^-1 |
| International gas constant | R | 8.314 | J/(mol K) |
| Electron charge | e | 1.602 x 10^-19 | C |
| Electron mass | m_e | 9.109 x 10^-31 | kg |
| Proton mass | m_p | 1.673 x 10^-27 | kg |
| Neutron mass | m_n | 1.675 x 10^-27 | kg |
Vacuum electric permittivity constant | epsilon_0 | 8.854 x 10^-12 | C^2/(N m^2) |
| Coulombic constant | k | 8.988 x 10^9 | N m^2/C^2 |
| Stefan-Boltzmann constant | sigma | 5.670 x 10^-8 | W/(m^2 K^4) |
| Atomic mass unit | u | 1.661 x 10^-27 | kg |

## Appendix B: SI Prefixes

| Obstacle words | Symbols | Multipliers |
|----------|----------|--------|
| Terra (tera) | T | 10^12 |
| Giga (giga) | G | 10^9 |
| Mega (mega) | M | 10^6 |
| kilo (kilo) | k | 10^3 |
| hecto (hecto) | h | 10^2 |
| deka (deka) | da | 10^1 |
| deci (deci) | d | 10^-1 |
| centi (centi) | c | 10^-2 |
| milli (milli) | m | 10^-3 |
| micro (micro) | mu | 10^-6 |
| nano (nano) | n | 10^-9 |
| pico (pico) | p | 10^-12 |
| femto (femto) | f | 10^-15 |

## Appendix C: Frequently used mathematical formulas


### Trigonometry

- sin^2(theta) + cos^2(theta) = 1
- sin(A +/- B) = sinA cosB +/- cosA sinB
- cos(A +/- B) = cosA cosB -/+ sinA sinB
- tan(theta) = sin(theta) / cos(theta)


### Basic Calculus

- d/dx (x^n) = nx^(n-1)
- d/dx (sin x) = cos x
- d/dx (cos x) = -sin x
- d/dx (e^x) = e^x


### Geometry

- Area of circle: A = pi r^2
- Volume of sphere: V = (4/3) pi r^3
- Surface area of the sphere: A = 4 pi r^2
- Volume of the cylinder: V = pi r^2 h

## Appendix D: Table of important radioactive elements in microbiology.

| Isotopes | Half-life | Radiation types | Applications in microbiology |
|---------|----------|----------|---------------------|
| C-14 | 5,730 years | beta- | Follow microbial metabolism |
| H-3 | 12.3 years | beta- | Study DNA/RNA synthesis |
| P-32 | 14.3 days | beta- | label DNA, RNA, protein |
| S-35 | 87.5 days | beta- | protein label |
| I-125 | 59.4 days | gamma, EC | Radioimmunoassay (RIA) |
| Co-60 | 5.27 years | beta-, gamma | Sterilized with gamma radiation |
| Cs-137 | 30.2 years | beta-, gamma | Sterilized with gamma radiation |
| Tc-99m | 6.01 hours | gamma | medical imaging |

## Appendix E: Frequently used unit conversion table


### Length

| From | To | Multiplier |
|-----|-----|--------|
| 1 m | cm | 100 |
| 1 m | mm | 1,000 |
| 1 m | micrometer | 1,000,000 |
| 1 m | nm | 1,000,000,000 |
| 1 inch | cm | 2.54 |
| 1 foot | m | 0.3048 |


### Temperature

- Celsius = K - 273.15
- Fahrenheit = (9/5) Celsius + 32
- K = Celsius + 273.15


### Energy

| From | To | Multiplier |
|-----|-----|--------|
| 1 J | cal | 0.2390 |
| 1 cal | J | 4.186 |
| 1 eV | J | 1.602 x 10^-19 |
| 1 kWh | J | 3.6 x 10^6 |

## Appendix F: Microbial size and biological structure

| Structure/microorganisms | Approximate size | Observation techniques |
|---------------------|-------------|----------------|
| Atom | 0.1-0.3 nm | X-ray crystallography |
| Water molecule | 0.275 nm | Theoretical calculations |
| DNA (diameter) | 2 nm | Cryo-EM, AFM |
| Ribosomes | 20-30 nm | Cryo-EM, TEM |
| Virus (smallest) | 20-30 nm | TEM, Cryo-EM |
| Viruses (largest) | 200-1000 nm | TEM, light microscope |
| Bacteria (smallest) | 200-300 nm | TEM, SEM |
| Bacteria (general) | 1-10 micrometer | Light microscope |
| Yeast cells | 3-10 micrometer | Light microscope |
| Red blood cells | 6-8 micrometer | Light microscope |
| Human cells (general) | 10-100 micrometer | Light microscope |
| Protozoa | 10-300 micrometer | Light microscope |

## Appendix G: Scientific tools and related physics principles

| Tools | Principles of Physics | Applications in Microbiology |
|-----------|-----------|---------------------|
| Light microscope | Light refraction, optics | Observe microorganisms |
| Electron microscope | Electron waves, magnetic fields | Study of nanoscale structures |
| Cryo-EM | Electron, cryogenic | 3D structures of proteins/viruses |
| Centrifuge | Centrifugal force | Separates cell components |
| Spectrophotometer | Light absorption | Microbial concentration measurement |
| PCR Thermal Cycler | Heat Transfer | Increase DNA |
| Autoclave | Steam pressure, temperature | Kills microorganisms |
| Flow Cytometer | Laser Optics | Count and Classify Cells |
| Optical Tweezers | Powered by laser light | Capture and manipulate single cells |
| AFM | Interatomic forces | Create images of microbial surfaces |
| Gamma irradiation machine | Radioactivity | Disinfection of food/medical supplies |
| Mass Spectrometer | Electromagnetic field | Microbial identification (MALDI-TOF) |

## Appendix H: Online learning resources and AI tools


### Learning platform

| Platform | Content |
|----------|---------|
| Khan Academy | Basic-Advanced Physics |
| MIT OpenCourseWare | MIT Physics |
| PhET Simulations | Simulate physics experiments |
| HyperPhysics | physics concept map |
| Coursera/edX | Online physics courses |


### AI tools for studying physics

| Tools | Types | Usage |
|--------------|--------|----------|
| Wolfram Alpha | AI Calculate | Solve Equations, Calculate Physics |
| ChatGPT/Claude | AI conversation | Explain concepts, help solve problems |
| AlphaFold | AI predicts structure | Predicts protein structure |
| MATLAB/Python | Calculation tools | Physics simulation |
| Arduino/Raspberry Pi | IoT Platform | Build a physics sensor |
# Glossary of Physics for Microbiology (Glossary)

## ก

**Law of Conservation of Energy:** Energy cannot be created or destroyed. But it can change form from one form to another. The total energy of a closed system is always constant. in microbiology This principle explains the change in energy in the metabolic process.

**Law of Conservation of Momentum:** The total momentum of a closed system is constant when there are no external forces acting on it. Used to describe particle collisions at the microscopic level.

**Coulomb's Law:** The force between two electric charges is directly proportional to the product of the charge sizes. and is inversely proportional to the square of the distance. Important in understanding interactions between charged molecules.

**Newton's Laws:** Three laws of motion that describe the relationship between force and the motion of objects. It is the basis of classical mechanics.

**Ohm's Law:** Electric current flowing through a conductor is directly proportional to the potential difference. and is inversely proportional to resistance (V = IR).

**Zeroth Law of Thermodynamics:** If object A is in thermal equilibrium with object C and object B is in thermal equilibrium with object C, then A and B are also in thermal equilibrium. It is the basis of temperature measurement.

**radioactivity (Radioactivity):** The decay of unstable nuclei by releasing particles or radiation. Used in radioactive tracer techniques in microbiology.

**Power (Power):** Work rate or energy transfer rate Its unit is watts (W). Power = work/time.

**Brownian Motion:** The random movement of small particles suspended in a liquid or gas. Caused by collisions with the molecules of the medium. Important in studying the behavior of nanoparticles and microorganisms.

**Projectile Motion:** The movement of an object under the force of gravity alone. with initial velocity in the horizontal direction

**Circular Motion:** Movement of an object along a circular path. There must be a centripetal force acting at all times. It is the principle of a centrifuge.

**radiation (Radiation):** Transfer of energy through electromagnetic waves or particles. No need to rely on middlemen.

**Thermal Conduction:** Transfer of heat through a material by vibration of particles. From a high temperature area to a low temperature area

**Convection (Convection):** Heat transfer by fluid movement. Important in incubator design

**Refraction of light (Refraction):** Changing the direction of light when traveling through media with different refractive indices. It is the basic principle of optics in a microscope.

**Reflection of light (Reflection):** Changing the direction of light when it hits a surface. The angle of incidence is equal to the angle of reflection.

## b

**Scalar magnitude (Scalar):** Physical quantities that have only magnitude, no direction, such as mass, temperature, energy.

## c

**Velocity:** The rate of change in the position of an object. is a vector quantity that has both magnitude and direction.

**Acceleration:** Rate of change in the speed of an object, units are m/s $^{2}$ 

**Specific Heat Capacity:** The amount of heat required to raise the temperature of 1 kilogram of substance by 1 degree Celsius. Water has a high specific heat capacity (4,186 J/kg·K), which is important for living things.

**Pressure:** Force per unit area Its unit is Pascal (Pa). Osmotic pressure is an important factor affecting microorganisms.

**Electrical Resistance:** Properties of materials that resist the flow of electric current. Its unit is ohms ( $\Omega$ ).

**Potential Difference/Voltage:** The difference in electric potential energy per unit charge between two points. Its unit is volts (V).

**Wavelength (Wavelength):** The distance between two adjacent corresponding points on the wave. The wavelength of light determines the resolution limit of the microscope.

**Latent Heat:** Energy required to change the state of a substance. without temperature change Important in the sterilization process

**electromagnetic wave (Electromagnetic Wave):** A wave consisting of electric and magnetic fields that vibrate perpendicular to each other. Travel at the speed of light Covers everything from radio waves to gamma rays.

## Mon

**Center of Gravity:** The point at which the total weight of an object acts. If the object is supported at this point The object is in balance.

## d

**Refractive Index:** The ratio of the speed of light in vacuum to the speed of light in a medium. Determine the properties of the lens in a microscope.

## Th

**Torque:** Moment of force is the product of the force and the perpendicular distance from the point of rotation. cause rotation

## n

**Newton (Newton, N):** Unit of force in the SI system equal to the force that causes a mass of 1 kilogram to accelerate 1 m/s $^{2}$ 

**Nucleus:** The central part of an atom that consists of protons and neutrons. They are very small compared to atoms.

## บ

**Battery (Battery):** Device that converts chemical energy into electrical energy. Keep the potential difference constant.

## P

**Electric Charge:** Basic properties of matter that create electrical force. There are two types: positive and negative ions.

**Vector Quantity:** Physical quantities that have both magnitude and direction, such as force, velocity, acceleration.

## P

**Kinetic Energy:** Energy resulting from the movement of objects KE = ½mv $^{2}$ 

**Potential Energy:** Energy stored in an object due to its position or condition.

## F

**Flagella:** Thread-like structures that extend from the bacterial cell. used in movement The rotation of flagella is an example of a molecular motor based on physics.

## m

**Mass:** The amount of matter in an object. It is measured in kilograms (kg). It is a scalar quantity.

**Momentum (Momentum):** The product of mass and velocity p = mv is a vector quantity.

## R

**Gamma Ray:** Electromagnetic radiation with very high energy. released from unstable nuclei Used to kill microorganisms

**Alpha Radiation:** A particle consisting of two protons and two neutrons emitted from an unstable nucleus. Has low penetrating power

**Beta Radiation:** Electrons or positrons emitted from the nucleus. Has medium penetrating power

**SI system (Système International d'Unités):** International system of units of measurement used in science. Consists of 7 base units.

## W

**Watt (Watt, W):** Unit of power in the SI system equal to 1 joule per second.

## S

**Electric Field:** The area around an electric charge where other charges feel a force. There is a direction from positive to negative charges.

**Equilibrium:** A condition in which the net force and torque acting on an object are equal to zero. Is the object at rest or moving at a constant speed?

**Electromagnetic spectrum (Electromagnetic Spectrum):** The entire range of electromagnetic waves. From radio waves, microwaves, infrared, visible light. ultraviolet, x-rays, and gamma rays

## O

**Temperature:** A quantity that indicates the heat level of an object. Relates to the average kinetic energy of the particles in an object.

**Speed:** Size of speed It is a scalar quantity and has units of m/s.

**Entropy:** A quantity that measures the disorder of a system. According to the second law of thermodynamics The entropy of a closed system always tends to increase. Important in understanding the direction of biochemical reactions.

## H

**Half-life:** The time it takes for a radioactive substance to decay until it remains half of its original amount. Used to select appropriate radioactive tracers for experiments.

---

## Important physical constants

| constant value | symbol | value | unit |
|----------|:---------:|------|-------|
| Speed of light in vacuum | c | $3.00 \times 10^{8}$ | m/s |
| Universal gravitational constant | G | $6.674 \times 10^{-11}$ | N·m $^{2}$ /kg $^{2}$ |
| Coulomb's constant | k | $8.99 \times 10^{9}$ | N·m $^{2}$ /C $^{2}$ |
| Electron charge | e | $1.602 \times 10^{-19}$ | C |
| Electron mass | $m_e$ | $9.109 \times 10^{-31}$ | kg |
| Proton mass | mₚ | $1.673 \times 10^{-27}$ | kg |
| Boltzmann's constant | kB | $1.381 \times 10^{-23}$ | J/K |
| Avogadro's constant | NA | $6.022 \times 10^{23}$ | mol $^{-1}$ |
| International gas constant | R | 8.314 | J/(mol·K) |
| Planck's constant | h | $6.626 \times 10^{-34}$ | J·s |
| Acceleration due to gravity | g | 9.81 | m/s $^{2}$ |
| Vacuum tolerance | $\epsilon$ ₀ | $8.854 \times 10^{-12}$ | C $^{2}$ /(N·m $^{2}$ ) |

## Basic SI units

| Quantity | Unit | Symbol |
|--------|---------|:---------:|
| Length | meters | m |
| mass | kilograms | kg |
| time | seconds | s |
| electric current | amperes | A |
| Temperature | Kelvin | K |
| Amount of substance | Moles | mol |
| luminous intensity | candela | cd |

## Prefixes for frequently used SI units

| Prefix | Symbol | Multiplier | Examples of usage |
|----------|:---------:|--------|---------------|
| Tera (tera) | T | $10^{12}$ | THz (infrared frequency) |
| giga (giga) | G | $10^{9}$ | GHz (microwave) |
| Mega (mega) | M | $10^{6}$ | MHz (radio waves) |
| kilo (kilo) | k | $10^{3}$ | kg (mass) |
| centi (centi) | c | $10^{-2}$ | cm (length) |
| milli (milli) | m | $10^{-3}$ | mL (volume) |
| Micro (micro) | $\mu$ | $10^{-6}$ | $\mu$ m (bacteria size) |
| nano (nano) | n | $10^{-9}$ | nm (light wavelength) |
| pico (pico) | p | $10^{-12}$ | pm (atomic size) |
| femto (femto) | f | $10^{-15}$ | fm (nucleus size) |

---
# Bibliography (References)

## Physics Textbook

Halliday, D., Resnick, R., & Walker, J. (2021). *Fundamentals of Physics* (12th ed.). John Wiley & Sons.

Serway, R. A., & Jewett, J. W. (2019). *Physics for Scientists and Engineers with Modern Physics* (10th ed.). Cengage Learning.

Giancoli, D. C. (2021). *Physics: Principles with Applications* (8th ed.). Pearson.

Young, H. D., & Freedman, R. A. (2020). *University Physics with Modern Physics* (15th ed.). Pearson.

Tipler, P. A., & Mosca, G. (2008). *Physics for Scientists and Engineers* (6th ed.). W. H. Freeman.

Knight, R. D. (2017). *Physics for Scientists and Engineers: A Strategic Approach* (4th ed.). Pearson.

Cutnell, J. D., & Johnson, K. W. (2018). *Physics* (11th ed.). John Wiley & Sons.

## Textbook of Biophysics and Biological Physics

Cotterill, R. (2002). *Biophysics: An Introduction*. John Wiley & Sons.

Glaser, R. (2012). *Biophysics: An Introduction* (2nd ed.). Springer.

Nelson, P. (2014). *Biological Physics: Energy, Information, Life* (Updated ed.). W. H. Freeman.

Hobbie, R. K., & Roth, B. J. (2015). *Intermediate Physics for Medicine and Biology* (5th ed.). Springer.

Tuszynski, J. A., & Kurzynski, M. (2003). *Introduction to Molecular Biophysics*. CRC Press.

## Microbiology Textbook

Madigan, M. T., Bender, K. S., Buckley, D. H., Sattley, W. M., & Stahl, D. A. (2022). *Brock Biology of Microorganisms* (16th ed.). Pearson.

Tortora, G. J., Funke, B. R., & Case, C. L. (2021). *Microbiology: An Introduction* (13th ed.). Pearson.

Prescott, L. M., Harley, J. P., & Klein, D. A. (2020). *Prescott's Microbiology* (11th ed.). McGraw-Hill.

Willey, J. M., Sherwood, L., & Woolverton, C. J. (2020). *Prescott's Microbiology* (11th ed.). McGraw-Hill Education.

## Artificial Intelligence and Machine Learning

Russell, S., & Norvig, P. (2021). *Artificial Intelligence: A Modern Approach* (4th ed.). Pearson.

Goodfellow, I., Bengio, Y., & Courville, A. (2016). *Deep Learning*. MIT Press.

Géron, A. (2022). *Hands-On Machine Learning with Scikit-Learn, Keras, and TensorFlow* (3rd ed.). O'Reilly Media.

Jumper, J., Evans, R., Pritzel, A., et al. (2021). Highly accurate protein structure prediction with AlphaFold. *Nature*, 596(7873), 583-589.

Greener, J. G., Kandathil, S. M., Moffat, L., & Jones, D. T. (2022). A guide to machine learning for biologists. *Nature Reviews Molecular Cell Biology*, 23(1), 40-55.

## Learning management

Spady, W. G. (1994). *Outcome-Based Education: Critical Issues and Answers*. American Association of School Administrators.

Yakman, G. (2008). STEAM Education: An overview of creating a model of integrative education. *Pupils' Attitudes Towards Technology (PATT-19) Conference*, Salt Lake City, Utah.

Barrows, H. S. (1996). Problem-based learning in medicine and beyond: A brief overview. *New Directions for Teaching and Learning*, 68, 3-12.

Hmelo-Silver, C. E. (2004). Problem-based learning: What and how do students learn? *Educational Psychology Review*, 16(3), 235-266.

## Related research documents

Berg, H. C. (2004). *E. coli in Motion*. Springer.

Purcell, E. M. (1977). Life at low Reynolds number. *American Journal of Physics*, 45(1), 3-11.

Phillips, R., Kondev, J., Theriot, J., & Garcia, H. (2012). *Physical Biology of the Cell* (2nd ed.). Garland Science.

Bialek, W. (2012). *Biophysics: Searching for Principles*. Princeton University Press.

Howard, J. (2001). *Mechanics of Motor Proteins and the Cytoskeleton*. Sinauer Associates.

Leake, M. C. (2013). *Single-Molecule Cellular Biophysics*. Cambridge University Press.

## Online resources

NIST (National Institute of Standards and Technology). (2019). *The International System of Units (SI)* (NIST Special Publication 330). Retrieved from https://www.nist.gov/pml/owm/metric-si/si-units.

PhET Interactive Simulations. University of Colorado Boulder. Retrieved from https://phet.colorado.edu/

Khan Academy. Physics courses. Retrieved from https://www.khanacademy.org/science/physics.

MIT OpenCourseWare. Physics courses. Retrieved from https://ocw.mit.edu/courses/physics/

---
# Index (Index)

## A
- Acceleration (acceleration), Chapter 3
- Alpha particle (Alpha particle), Chapter 12
- Ampere (Ampere), Chapter 1, 10
- Archimedes' principle (Archimedes' principle), Chapter 6
- Artificial Intelligence (Artificial Intelligence), all chapters
- ATP (Adenosine Triphosphate), Chapter 7, 9
- Autoclave (autoclave), Chapter 9

## B
- Battery (Battery), Chapter 10
- Beta particle (Beta particle), Chapter 12
- Boiling point (boiling point), Chapter 9
- Boltzmann constant (Boltzmann's constant), Chapter 9
- Brownian motion (Brownian motion), Chapters 3, 5

## C
- Calorimetry (calorimetry), Chapter 9
- Capacitor (capacitor), Chapter 10
- Center of gravity (Center of gravity), Chapter 6
- Centripetal force (force towards the center), Chapter 4
- Centrifugation (Centrifugation), Chapter 4, 6
- Chemotaxis (Chemotaxis), Chapter 2, 3
- Circular motion (circular motion), Chapters 3, 4
- Collision (collision), Chapter 5
- Concave lens (concave lens), Chapter 11
- Concave mirror (concave mirror), Chapter 11
- Conduction (heat conduction), Chapter 9
- Conservation of energy (conservation of energy), Chapter 7
- Conservation of momentum (Conservation of momentum), Chapter 5
- Convection (convection), Chapter 9
- Convex lens (convex lens), Chapter 11
- Coulomb's law (Coulomb's law), Chapter 10
- Current (electric current), Chapter 10

## D
- Decay constant (decay constant), Chapter 12
- Deep learning (deep learning), Chapter 11, 12
- Density (density), Chapter 1, 6
- Diffraction (diffraction), Chapter 11
- Displacement (displacement), Chapter 2, 3
- DNA electrophoresis (DNA Electrophoresis), Chapter 10
- Dosimetry (radiation dose measurement), Chapter 12

## E
- Efficiency (efficiency), Chapter 7, 8
- Elastic collision (elastic collision), Chapter 5
- Electric charge (electric charge), Chapter 10
- Electric circuit (electric circuit), Chapter 10
- Electric field (electric field), Chapter 10
- Electric potential (electric potential), Chapter 10
- Electromagnetic spectrum (electromagnetic spectrum), Chapter 11, 12
- Electromagnetic wave (electromagnetic waves), Chapter 11
- Electron microscope (electron microscope), Chapter 11
- Electrophoresis (Electrophoresis), Chapter 10
- Electrostatics (static electricity), Chapter 10
- Energy (Energy), Chapter 7
- Entropy (Entropy), Chapter 9
- Equilibrium (equilibrium), Chapter 6

## F
-First law of thermodynamics (First Law of Thermodynamics), Chapter 9
- Flagella (Flagella), Chapter 2, 3, 4
- Flow cytometry (Flow Cytometry), Chapter 11
- Fluorescence microscopy (Fluorescent Microscopy), Chapter 11
- Force (Force), Chapter 4
- Free body diagram (free body diagram), Chapter 4, 6
- Frequency (frequency), Chapter 11
- Friction (friction), Chapter 4

## G
- Gamma ray (gamma rays), Chapter 12
- Gel electrophoresis (Gel Electrophoresis), Chapter 10
- Gravitational potential energy (gravitational potential energy), Chapter 7

## H
- Half-life (Half-life), Chapter 12
- Heat (Heat), Chapter 9
- Heat capacity (heat capacity), Chapter 9
- Heat transfer (heat transfer), Chapter 9
- Hooke's law (Hooke's law), Chapter 7

## I
- Impulse (impulse), Chapter 5
- Inclined plane (inclined plane), Chapter 8
- Inelastic collision (inelastic collision), Chapter 5
- Inertia (inertia), Chapter 4
- Interference (interference), Chapter 11
- Ionizing radiation (ionizing radiation), Chapter 12
- Isotope (Isotope), Chapter 12

## J
- Joule (Joule), Chapter 7

## K
- Kelvin (Kelvin), Chapter 1, 9
- Kilogram (kilogram), Chapter 1
- Kinetic energy (kinetic energy), Chapter 7
- Kirchhoff's laws (Kirchhoff's laws), Chapter 10

## L
- Latent heat (latent heat), Chapter 9
- Lens (Lens), Chapter 11
- Lever (beam), Chapter 8
- Light microscope (light microscope), Chapter 11

## M
- Machine learning (machine learning), all chapters
- Magnification (magnification), Chapter 11
- Mass (mass), Chapter 1, 4
- Mechanical advantage (mechanical ratio), Chapter 8
- Mechanical energy (mechanical energy), Chapter 7
- Membrane potential (membrane potential), Chapter 10
- Metabolism (metabolism), Chapter 7, 9
- Meter (meter), Chapter 1
- Micrometer (Micrometer), Chapter 1
- Microscopy (Microscopy), Chapter 11
- Momentum (Momentum), Chapter 5
- Moment of force (Moment of force), Chapter 6

## N
- Newton (Newton), Chapter 4
- Newton's laws of motion (Newton's laws of motion), Chapter 4
- Nuclear fission (fission), Chapter 12
- Nuclear fusion (Fusion), Chapter 12
- Numerical aperture (numerical value of aperture), Chapter 11

## O
- OBE (Outcome-Based Education), all chapters
- Ohm's law (Ohm's law), Chapter 10
- Optical microscope (light microscope), Chapter 11
- Osmotic pressure (osmotic pressure), Chapter 6

## P
- Parallel circuit (parallel circuit), Chapter 10
- Pascal (Pascal), Chapter 6
- PBL (Problem-Based Learning), all chapters
- Pipette (Pipette), Chapter 1, 8
- Potential energy (potential energy), Chapter 7
- Power (power), Chapter 8
- Pressure (pressure), Chapter 6, 9
- Projectile motion (projectile motion), Chapter 3
- Pulley (pulley), Chapter 8

## R
- Radiation (Radiation), Chapter 9, 12
- Radioactive decay (radioactive decay), Chapter 12
- Radioactive tracer (radioactive tracer), Chapter 12
- Radioisotope (Radioactive Isotopes), Chapter 12
- Refraction (Refraction), Chapter 11
- Resistance (Resistance), Chapter 10
- Resolution (Resolution), Chapter 11
- Reynolds number (Reynolds number), Chapter 3, 4

## S
- Scalar (scalar quantities), Chapter 2
- Second (second), Chapter 1
- Second law of thermodynamics (Second Law of Thermodynamics), Chapter 9
- SEM (Scanning Electron Microscope), Chapter 11
- Series circuit (series circuit), Chapter 10
- SI units (SI units), Chapter 1
- Simple machine (simple machine), Chapter 8
- Snell's law (Snell's law), Chapter 11
- Specific heat capacity (specific heat capacity), Chapter 9
- Speed (speed rate), Chapter 3
- Spring constant (Spring constant), Chapter 7
- Static equilibrium (static equilibrium), Chapter 6
- STEAM Education, every chapter
- Sterilization (sterilization), Chapter 9, 12

## T
- TEM (Transmission Electron Microscope), Chapter 11
- Temperature (temperature), Chapter 1, 9
- Thermal equilibrium (thermal balance), Chapter 9
- Thermodynamics (Thermodynamics), Chapter 9
- Torque (Torque), Chapter 6
- Total internal reflection (total reflection), Chapter 11

## U
- Ultracentrifuge (Ultracentrifuge), Chapter 4
- Uniform motion (uniform movement), Chapter 3
- Unit conversion (unit conversion), Chapter 1
-UV sterilization (UV Disinfection), Chapter 11, 12

## V
- Vector (Vector), Chapter 2
- Velocity (speed), Chapter 3
- Viscosity (viscosity), Chapter 3, 4
- Voltage (voltage), Chapter 10

## W
- Watt (Watt), Chapter 8
- Wavelength (wavelength), Chapter 11
- Wedge (Wedge), Chapter 8
- Weight (weight), Chapter 4
- Wheel and axle (wheel and axle), Chapter 8
- Work (work), Chapter 7
- Work-energy theorem (Work-energy theorem), Chapter 7

##
- X-ray (X-rays), Chapter 11, 12
- X-ray crystallography (X-ray Crystallography), Chapter 11

---