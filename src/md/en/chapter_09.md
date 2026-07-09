# Chapter 9: Thermodynamics and Intelligent Heat Control Systems (Thermodynamics and Smart Thermal Control)

 ![ภาพประกอบบทที่ 9](./images/ch09.png) 
*Image 9.1: A smart incubator that uses IoT and AI to precisely control temperature and humidity. To create the most suitable conditions for microbial growth. It can automatically adjust the conditions according to the growth phase*

## Chapter teaching management plan
### Content topic
1. Introduction: Heat and the maintenance of homeostasis in living things.
2. Temperature and heat (specific heat capacity)
3. Heat transfer (conduction, convection, radiation)
4. Laws of thermodynamics in biological systems
5. Thermodynamic technology in microbiology in the digital age (Smart Incubators, IoT, AI Thermal Control)
6. Cryopreservation and Digital Twin

### Behavioral objectives
When you have finished studying this chapter Students can:
1. Accurately calculate the amount of heat involved in the microbiological incubation and sterilization process.
2. Explain the mechanism of heat transfer in laboratory equipment and biological systems.
3. Explain the application of the laws of thermodynamics to analyze the stability of heat control systems.
4. Design and apply a basic intelligent temperature control system using a microcontroller.
5. Explain the concept of Digital Twin and the use of AI in improving the cell freezing process. (Cryopreservation) possible

### Teaching methods and learning activities
1. Lecture on thermodynamics in modern microbiology laboratories.
2. Demonstration of Smart Incubator working through the IoT platform
3. Group activity: Design a Predictive Control Algorithm.
4. STEAM activity: Programming a microcontroller to maintain the temperature in a simulated incubator.

### Teaching media
1. Teaching documents, Chapter 9
2. Microcontroller equipment set (Arduino/ESP32) and temperature sensor
3. Heat transfer simulation software or IoT portal example
4. Video explaining the process Cryopreservation and the formation of ice crystals

### Measurement and evaluation
1. Solving the problem of calculating the amount of heat in the incubator and autoclave.
2. Evaluation of programming and maintaining temperature in STEAM activities.
3. Answering analytical questions in the PBL scenario of freezer failure management with Digital Twin.

---

## 9.1 Introduction: Heat and life

Heat as a form of energy It is a fundamental physics principle that plays a crucial role in the dynamics of biological systems. The chemical and physical changes that occur within cells are governed by the principles of thermodynamics. (Thermodynamics)** which determines the direction and possibility of a reaction (Reaction), especially in the context of microbiology. Temperature directly affects the rate of chemical reactions (Reaction Kinetics) and the stability of the molecular structure of proteins and cell membranes. Enzyme work which is the catalyst for biochemical reactions Relying on the most appropriate molecular arrangement And will show maximum efficiency when in a specific temperature condition (Optimum Temperature). If the temperature deviates from the optimum point Even just a little The kinetic energy of the molecule changes. Resulting in deterioration (Denaturation) of protein structure which is the result of the phase state change. and leads to the complete loss of biological functions and stability of cells.

From the perspective of microbiology Controlling heat transfer is therefore the key to managing biological processes. From the cultivation and incubation of microorganisms to the preservation of sensitive biological samples Understanding the principles of heat transfer and heat balance is the basis for designing the most accurate and efficient temperature control methods. This control is especially important in the management of biological industrial processes such as pasteurization. (Sterilization) to guarantee microbiological safety. and maintaining cell integrity through freezing techniques. (Cryopreservation), which controls the change in water state to avoid the formation of ice crystals that destroy the cell structure.

Therefore, this part of the study focuses on linking thermodynamic principles and heat transfer dynamics with challenges in microbiology research. In particular, the application of modern digital technology for smart temperature control (Smart Thermal Control), such as integrating artificial intelligence (AI) and machine learning to create microbial growth models. and the use of Digital Twin technology along with Cryopreservation To predict optimal storage conditions This combination of basic physics understanding and technological innovation It allows for the most efficient management of biological samples. and drive new discoveries in the field of microbiology has made great strides

### AI analysis add-on
As a professor of physics and mathematics with expertise in Digital Microbiology, I offer computational examples and challenges that connect advanced thermodynamics and data processing principles to the science of microbiology.

---

## 1. Detailed calculation example (Solved Advanced Example)

### Topic: Calculation of heat transfer rate and design of temperature control system for incubators (Heat Transfer and Incubation System Design)

**Situation:**
Researchers want to design an incubator (Smart Incubator) that must maintain a constant temperature. $37.00 \pm 0.10^\circ\text{C}$ inside the breeding room Using the principles of heat transfer such as convection (Convection) and heat conduction (Conduction) to ensure that the heat is distributed evenly. And can calculate the power required for temperature control using the AI system.

**Required information:**
* Volume of chamber ( $V$ ): $0.01 \text{ m}^3$ 
* Target temperature ( $T_{target}$ ): $37.0^\circ\text{C}$ 
* Temperature outside the chamber ( $T_{ambient}$ ): $25.0^\circ\text{C}$ 
* Air heat transfer coefficient (average, $\bar{h}_{air}$ ): $0.25 \text{ W}/(\text{m}^2\cdot\text{K})$ 
* Surface area of the incubator where heat must be transferred ( $A$ ): $0.5 \text{ m}^2$ 
* Assume temperature difference to be overcome ( $\Delta T$ ): $12.0 \text{ K}$

**Question:**
Calculate the minimum thermal energy ( $Q$ ) that the system must transmit to maintain temperature equilibrium. and calculate the required power ( $P$ ) of the temperature control system required to handle the temperature difference ( $T_{target} - T_{ambient}$ ).

**How to do it (Detailed Solution):**

**Step 1: Calculate the minimum heat energy required ( $Q$ )**
We use the Simplified Heat Transfer Equation to estimate the energy that must be transferred to adjust the temperature of the system:
 $$Q = \frac{T_{target} - T_{ambient}}{R_{thermal}}$$ 
*Note: Because we are in the context of a complex system. We will use an approximation of the energy required to overcome the temperature difference ( $\Delta T$ ) through a given surface area*.

 $$Q = \bar{h}_{air} \cdot A \cdot \Delta T$$ 

Substitute the value:
 $$Q = (0.25 \text{ W}/(\text{m}^2\cdot\text{K})) \cdot (0.5 \text{ m}^2) \cdot (12.0 \text{ K})$$ 
 $$Q = 1.5 \cdot 12.0$$ 
 $$Q = 18.0 \text{ W}$$ 

**Results:** The minimum thermal energy that the system must transmit to maintain temperature balance is **18.0 Watts**

**Step 2: Calculate the power required ( $P$ )**
The electrical power ( $P$ ) required is the thermal energy ( $Q$ ) divided by the temperature difference ( $\Delta T$ ) that we are trying to control. By considering the efficiency of the control system:
 $$P = \frac{Q}{\Delta T} \cdot \text{Efficiency}$$ 

If considering the energy requirements to maintain the temperature level (assuming that the energy conversion efficiency is 100% and we take into account losses according to the system's thermodynamic equations):
 $$P = \frac{18.0 \text{ W}}{12.0 \text{ K}} \cdot 1.0$$ 
 $$P = 1.5 \text{ W}$$ 

**Conclusion:**
The temperature control system used to maintain this balance requires a calculated power output of **1.5 watts** (plus the power required to operate the sensors and AI control system). This figure shows that even in small systems, Physical calculations are also critical in determining energy requirements for controlling biological processes.

---

## 2. PBL (Problem-Based Learning) challenges

These problems are designed to allow students to use their knowledge of thermodynamics, statistics, and AI principles to solve real-world problems in a microbiology laboratory.

### Challenge 1: AI-driven Real-time Temperature Prediction (AI-driven Real-time Temperature Prediction)

**Situation:**
The lab cultivates bacterial cells (such as *E. coli*) using a Smart Incubator system controlled with IoT and Machine Learning (ML). The goal is to maximize the growth rate (Maximum Growth Rate, which depends on the Optimum Temperature). The researchers collected temperature measurement data ( $T$ ) every 60 seconds and cell growth rate data (Growth Rate, $G$ ) for 48 hours.

**Challenge Questions:**

1. **Modeling (Modeling):** Students must design an artificial neural network (Neural Network) or a regression model (Regression Model) to create a relationship between the measured temperature ( $T$ ) and the cell growth rate ( $G$ ) by taking into account the effects of enzymes caused by temperature (Enzyme Kinetics).
2. **Predictive Control:** Use the model created to predict that If the current temperature ( $T_{current}$ ) increases by $0.5^\circ\text{C}$ in the next 1 hour How will the growth rate ( $G$ ) change? And how should the IoT system adjust the temperature to ensure that the cell remains in an optimal state ( $G_{max}$ ) by considering actual temperature fluctuations (noise)?
3. **Risk Analysis:** If the AI system predicts that the most suitable temperature is $37.2^\circ\text{C}$ However, due to the instability of the heat transfer system Causes a temperature swing ( $T_{fluctuation}$ ) to $1.5^\circ\text{C}$ in a short period of time. What will be the effect on Enzyme Denaturation and Cell Death Rate? Calculate the mathematical risk of this mistake.

### Challenge 2: Simulation Cryopreservation with Digital Twin (Digital Twin for Cryopreservation Simulation)

**Situation:**
The research team wanted to simulate the freezing and thawing process of temperature-sensitive microorganisms to find the safest way to store them. It uses the concept of Digital Twin, which is a virtual simulation of all physical and biological processes.

**Challenge Questions:**

1. **Thermodynamic modeling (Thermodynamic Modeling):** Create a differential equation that describes the temperature and heat changes ( $T(t)$ and $Q(t)$ ) within a cell sample during the freezing and thawing processes, including the material properties (Heat Capacity, $C_p$ ) and the sample's heat transfer (Thermal Conductivity, $k$ ).
2. **Ice Crystal Simulation:** Use this Digital Twin model to predict how If the temperature reduction rate during Freezing is too fast (for example, the temperature reduction rate exceeds $0.1^\circ\text{C}/\text{min}$ ) What will be the effect on the ice crystal structure and structural damage to the cell membrane (Cell Membrane Integrity)?
3. **Finding Optimal Storage Conditions:** Determine the thermodynamic conditions (e.g. heat transfer rate, freezing temperature) that are most appropriate. To achieve the least energy change and maintain the integrity of cells It presents the results in the form of control conditions that the AI ​​can use to operate the machine. Cryopreservation possible

---
**Design reason:**

* **Connection:** Both problems emphasize connections between basic principles of physics. (thermodynamics, heat transfer) with applications in biology (enzymes, growth, freezing)
* **Challenge:** Students must not just memorize formulas. But they must be able to model mathematically and use their understanding of physics in risk assessment and control system design. (which is the core of Digital Microbiology)
* **Real context:** The problem reflects the work of modern laboratories that rely on calculations and data-driven decision making.

## 9.2 Temperature and heat

As a Thai language expert and university teacher We would like to improve the said content to have academic depth and connect it to the context of modern microbiology as follows.

***

**Temperature, T: A measure of the kinetic and dynamic energy of biological systems**

In physics, temperature (T) is not just a measure of how hot or cold it is. Rather, it is a quantitative measure that reflects the kinetic state of a system with a deeper definition. Temperature is a measurement **Average Kinetic Energy** of all the molecules and particles that make up that object. This is consistent with the principles of Statistical Mechanics. The higher the temperature, The higher the average kinetic energy of the molecules in the system. This results in a significant increase in the movement and frequency of molecular vibrations. In the context of microbiology Temperature plays a very important role in the metabolic processes of microorganisms. Growth rate (Growth Rate) and the dynamics of enzyme activity (Enzyme Kinetics) because temperature determines the rate of collisions and reactions of molecules. which is the basis of all biochemical activities.

**Heat, Q): energy transfer and thermodynamic equilibrium**

Heat (Q) is the energy transfer that occurs when heat is transferred from a system with a higher temperature to a system with a lower temperature. The dynamics of this heat is controlled by the principles of thermodynamics. (Thermodynamics) and involves changes in the state of energy at the molecular level. Heat transfer is the basic mechanism that controls the exchange of energy between living things and the environment. in microbiological systems Heat plays an important role in determining the stability of protein structures (Protein Folding), changes in the viscosity of cell membranes (Membrane Fluidity), and the occurrence of phase change phenomena (Phase Transitions), which are factors that determine the survival and adaptation of living things in different environments. Understanding heat transfer allows us to analyze and predict the physiological and biochemical behavior of microorganisms in various conditions, such as within biofilms or in fermentation conditions. (Fermentation)

### AI analysis add-on
As a professor of physics and mathematics with expertise in Digital Microbiology, I would like to present an example calculation and challenge:

---

## 1. Detailed calculation example (Solved Advanced Example)

### Problem: Analysis of heat energy in microbial cell culture.

A microbiology laboratory wants to culture a bacterial strain. $\text{E. coli}$ that has an appropriate growth rate by wanting to maintain the culture temperature at $37.0 \, \text{°C}$ and there is heat transfer from the system to the environment. When the culture is grown for 6 hours and it is known that the total heat energy loss (Q) of the system is equal to $5500 \, \text{J}$. 

**Question:**

1. Convert the initial and final temperatures of the system from degrees Celsius to Kelvin (K).
2. If considering the relationship between temperature and average kinetic energy of particles (according to kinetic theory) and the heat energy transferred in the system (Q). Calculate the average kinetic energy (E_avg) of the particles of $\text{E. coli}$ with temperature $37.0 \, \text{°C}$ 
3. How many joules of cumulative heat energy is required for this system to maintain a constant temperature throughout the culture period?

**Answer style:**

**1. Temperature unit conversion:**
* Initial temperature ( $T_{initial}$ ): $37.0 \, \text{°C}$ 
 $$T_{initial} (\text{K}) = 37.0 + 273.15 = 310.15 \, \text{K}$$ 
* final temperature ( $T_{final}$ ): $37.0 \, \text{°C}$ 
 $$T_{final} (\text{K}) = 37.0 + 273.15 = 310.15 \, \text{K}$$ 

**2. Average kinetic energy of particles (E_avg):**
* Assume that the system is an ideal object with average kinetic energy. $E_{avg} = \frac{3}{2} k_B T$ (where $k_B$ is the Bolzmann constant)
* Due to the constant temperature at $310.15 \, \text{K}$ :
 $$E_{avg} = \frac{3}{2} k_B (310.15 \, \text{K})$$ 
 *(Note: Calculating the numerical value of $E_{avg}$ requires the value $k_B$, which depends on the deep physics context. But in the context of connecting with digital data We focus on showing physical relationships)*

**3. Calculation of heat energy required:**
* The heat energy lost ( $Q_{loss}$ ) is $5500 \, \text{J}$. 
* The additional heat energy that must be added ( $Q_{input}$ ) to maintain the system's balance is $5500 \, \text{J}$ 
 $$Q_{input} = Q_{loss} = 5500 \, \text{J}$$ 

---

## 2. PBL (Problem-Based Learning) challenges

These problems are designed to allow students to use their knowledge of physics and mathematics to interpret microbiological data. and linked to data processing with artificial intelligence (AI)

### Challenge 1: Finding the thermodynamic balance for increasing growth rates

**Context:** Researchers are studying the effect of temperature ( $\text{T}$ ) on the growth rate of bacteria. $\text{Bacillus subtilis}$ in the culture medium Using data obtained from digital temperature sensors and want to define The optimal "thermodynamic equilibrium point" for maximizing growth rate.

**Required information:**
* Measured growth rate ( $G$ ): increases by $15\%$ when $\text{T}$ increases by $1 \, \text{°C}$ within the range $30 \, \text{°C} - 45 \, \text{°C}$ 
* Heat transfer constant (Thermal Conductivity, $\kappa$ ): $0.6 \, \text{W}/\text{m}\cdot\text{K}$ 
* Assume that the mass of the culture medium ( $m$ ) is equal to $1000 \, \text{g}$ and the cross-sectional area of heat transfer ( $A$ ) is equal to $0.01 \, \text{m}^2$. 
* Heat lost per unit time ( $P_{loss}$ ) calculated from the heat transfer equation: $P_{loss} = \kappa A \Delta T$ 

**Questions for students:**

1. Use the principles of heat transfer to create an equation to calculate the heat energy that the system loses per minute ( $P_{loss}$ ) when the temperature of the culture medium changes from $35 \, \text{°C}$ is $40 \, \text{°C}$ 
2. From the obtained equation Analyze whether the change in the measured growth rate (15% per $1 \, \text{°C}$ ) is consistent with thermodynamic principles. (Thermodynamics) or not, and explains the relationship between the kinetic energy of molecules and the metabolic rate of microbial cells.
3. If temperature measurement data ( $T$ ) is fed into an AI model to predict growth rates ( $G$ ), how would students adjust the physics parameters ( $\kappa$ and $m$ ) so that the AI model has the highest accuracy in predicting results? It is based on the principle that the energy transferred must correspond to biological kinetics.

### Challenge 2: Sensor data discrepancy analysis and AI processing

**Context:** Researchers used digital temperature sensors to monitor culture temperatures and used AI to analyze temperature change patterns to predict infection conditions.

**Situation:**
Digital sensor system measures temperature at $37.00 \, \text{°C}$ But from the high frequency measurement data (High-frequency data) that was sent into AI was found to have an average of the error (Noise) of the actual measurement (Actual Temperature) equal to $\pm 0.1 \, \text{°C}$ and has higher volatility than specified.

**Questions for students:**

1. If the error value This $\pm 0.1 \, \text{°C}$ is converted to Kelvin units. and used to calculate the different average kinetic energy values ​​of the microbial particles subjected to this measurement. Show that the difference in average kinetic energy caused by the error $\pm 0.1 \, \text{°C}$ What is statistical significance in microbiological decision making?
2. Design a conceptual algorithm for the AI system that receives temperature data with this discrepancy so that the AI can distinguish between "Normal growth conditions" and "Thermodynamic stress conditions" (Thermal Stress) precisely. Emphasis is placed on integrating the principles of energy and thermodynamics to reduce data uncertainty.
3. Suppose we want to reduce the uncertainty of the temperature measurement to $\pm 0.01 \, \text{°C}$ How would students suggest physics and engineering approaches that could be used to improve the accuracy of digital sensors (e.g., improving kinetic energy measurements)?

### 9.2.1 Specific Heat Capacity

**Specific heat capacity (c)** is the amount of heat required to change the temperature of 1 kilogram of a substance by 1 Kelvin (or 1 degree Celsius).

> **Q = mc $\Delta$ T**

Water has a very high specific heat capacity (about 4,184 J/kg·K), which is a very important property for living things. Because most cells are made up of water. Water's high c value means it can absorb or release a lot of heat with little change in temperature. Helps maintain a stable environment within the cell.

## 9.3 Heat Transfer

Heat transfer is a fundamental physics principle that is of critical importance to chemical and biological processes. This is especially true in the context of biological systems and microbiology. Understanding these three mechanisms of heat transfer allows us to analyze and control energy changes at the molecular level. which directly affects the growth rate of microorganisms enzyme reaction and the function of cell membranes

The heat transfer mechanism is divided into three main methods. Each method has clearly different energy transfer characteristics. **Thermal conductivity (Conduction)** is the transfer of heat through a solid medium. This is caused by the vibration and collision of adjacent particles. This transfer depends on the material properties and temperature. This is important in studying energy transfer through microbial cell membranes and the diffusion of internal molecules in biological solutions.

**Convection (Convection)** is the transfer of heat through the movement of fluid. (liquid or gas) which occurs when fluids of different densities move It is an important mechanism for transporting energy in biological systems, such as the movement of food and nutrients in growth media or heat exchange within the body of living things. This ability to convection therefore plays an important role in determining the metabolic rate and growth of microbial populations.

Finally **heat radiation (Radiation)** is the transfer of heat in the form of electromagnetic waves (such as infrared radiation) which can occur without the need for a medium. Radiation is important in non-contact temperature sensing of living organisms and in evaluating energy transfer between molecules in biochemical systems. Including applications in advanced microbiological analysis techniques, such as using infrared spectroscopy to study the thermal structure of biological substances. All of this is fundamental to understanding energy dynamics at the microbiological level.

### AI analysis add-on
**1. Detailed calculation example (Solved Advanced Example)**

**Situation:** Temperature control and heat transfer in a microbial cell culture system (Bioreactor Simulation)

**Question:** To grow bacteria in a cylindrical flask with a volume $V = 500 \text{ ml}$ using a culture medium solution (Broth) which has a specific heat capacity ( $C_p$ ) equal to $3.5 \text{ kJ/(kg}\cdot\text{K)}$ and the mass of the culture medium ( $m$ ) equal to $500 \text{ g}$ if wanting to maintain a constant internal temperature at $37.0^\circ\text{C}$ and the system loses heat by convection and heat radiation (Radiation) through the flask wall. (Assume that total heat transfer must be calculated to optimize temperature control.) Calculate the required heat transfer rate per unit of time ( $Q$ ) that the system must handle. to maintain temperature balance Let the total heat transfer coefficient of the wall ( $\text{U}$ ) be $15 \text{ W/(m}^2\cdot\text{K)}$ and the total surface area ( $A$ ) of the flask is $25 \text{ cm}^2$. 

**Calculations:**

**Step 1: Calculate the amount of heat that must be kept constant ( $\text{Heat Capacity}$ )**
 $$Q_{\text{required}} = m \cdot C_p \cdot \Delta T$$ 
where $\Delta T$ is the temperature difference that must be maintained ( $37.0^\circ\text{C}$ )

 $$Q_{\text{required}} = (500 \text{ g}) \cdot (3.5 \text{ kJ/(kg}\cdot\text{K)}) \cdot (37.0^\circ\text{C})$$ 
 $$Q_{\text{required}} = (1750 \text{ kg}) \cdot (3.5 \text{ kJ/(kg}\cdot\text{K)}) \cdot (37.0 \text{ K})$$ 
 $$Q_{\text{required}} = 223,750 \text{ kJ}$$ 

**Step 2: Convert the heat to be handled into watt-seconds (Joules)**
 $$Q_{\text{required}} = 223,750,000 \text{ J}$$ 

**Step 3: Calculate the heat transfer rate through the wall (Heat Transfer Rate)**
Because the problem determines the total heat transfer coefficient ( $\text{U}$ ):
 $$Q = U \cdot A \cdot \Delta T$$ 
where $A$ must be in units. $\text{m}^2$ 
 $$A = 25 \text{ cm}^2 = 25 \times 10^{-4} \text{ m}^2 = 0.0025 \text{ m}^2$$ 
 $$\Delta T = 37.0^\circ\text{C} - T_{\text{ambient}}$$ (assuming $T_{\text{ambient}}$ is the outside temperature to be maintained)

To find the rate of heat transfer to be handled in watts (W):
 $$Q_{\text{transfer}} = (15 \text{ W/(m}^2\cdot\text{K)}) \cdot (0.0025 \text{ m}^2) \cdot (37.0 \text{ K})$$ 
 $$Q_{\text{transfer}} = 1.3875 \text{ W}$$ 

**Conclusion:**
The system must manage and control the rate of heat transfer through the flask walls. (and convection and radiation are controlled) equal to $1.3875 \text{ W}$ to maintain the intended temperature balance within the system.

***

**2. 2 PBL (Problem-Based Learning) challenge questions**

**Problem 1: Increasing growth efficiency by controlling convection (Convection Control in Bioprocess)**

**Context:** The microbiology research team used a thin-film bioreactor to produce protein from algae. The temperature is measured in real time using a digital sensor. and uses a liquid circulation mechanism (Convection) to distribute heat evenly.

**Challenge Questions:**
Students will design and simulate a system to control fluid flow (Flow rate, $v$ ) and fluid temperature ( $\Delta T$ ) in order to increase the growth rate of microbial cells as high as $15\%$ by considering that changing the flow rate affects the convection rate ( $Q_{\text{conv}}$ ) and the distribution of the nutrient mass in the thin film.

**Mission:**
1. Define the physical equation that links fluid flow rate (Reynolds Number) with heat transfer by convection in the system.
2. Create a mathematical model to calculate how to adjust the flow rate of the pump ( $v$ ) to ensure that the heat transfer rate that occurs (Convection) will cause the cell to reach a consistent temperature within tolerances. $\pm 0.5^\circ\text{C}$ throughout the system
3. Present guidelines for using data from sensors (Digital Microbiology Data) to adjust control parameters to maximize productivity. Emphasis is placed on saving thermal energy.

**Problem 2: Thermal Analysis and AI Data Processing for Process Improvement (Thermal Analysis and AI Optimization)**

**Context:** Biological pharmaceutical production plants use a bioreactor system with multiple channels. (Multi-chamber Bioreactor) where each chamber has different heat transfer conditions (Conduction, Convection, Radiation). The system is equipped with an infrared camera to collect 3D surface temperature data and uses artificial intelligence (AI) models to analyze the risk of errors in the production process.

**Challenge Questions:**
1. Design a Data Processing Algorithm that uses physics techniques to distinguish the effects of each form of heat transfer (Conduction, Convection, Radiation) occurring within and around the reactor system.
2. Develop physical indicators that can use AI to identify "Thermal Stress Points" that may affect cell viability.
3. Present a method of using AI-derived results to dynamically adjust the temperature control equation (PID Control Loop) to maintain process stability for maximum efficiency. and reduce the risk of contamination caused by abnormal temperatures.

**Learning Goals:** Students will learn to integrate principles of heat transfer (physics) with biological information. and signal processing techniques (AI) to create a highly efficient production process control system in the Digital Microbiology era.

## 9.4 Laws of Thermodynamics

thermodynamic principles (Thermodynamics), which consists of these three laws. It is not just a basic law of physics. But it is also a conceptual framework used to explain the behavior of all systems in nature. including biological systems as well at the microbiological level Understanding these laws is critical to understanding the dynamics of living things. Because living things are open systems that exchange energy and matter with the environment, the Zero Law is the foundation for measuring temperature that indicates thermal balance. And it is an important condition that allows us to determine the state of thermodynamic equilibrium of living things.

The First Law of Energy Conservation ($\Delta U = Q - W$) explains that energy is neither created nor destroyed. But there has only been a change in form. In the context of microbiology This law describes the metabolism of living things. The energy received from food is transformed into energy within cells (such as ATP) and heat energy is released into the environment. Studying this energy transfer is very important in analyzing the growth rate and survival of microorganisms. Especially in the study of heat transfer across cell membranes (Membrane) and energy exchange with the outside environment.

However, the most powerful law for understanding the direction of biological processes is the Second Law, which is related to the concept of entropy. An increase in entropy in an isolated system is inevitable. This causes biological processes to proceed in a direction that increases overall disorder. Studying entropy in biological systems helps us understand why living things use energy. (Transfer of energy from high to low temperature) and how living things can maintain order within themselves. which is a complex phenomenon Modern microbiology research is exploring the relationship between cellular entropy management. The flow of protons (Proton Gradient) and the occurrence of chemical reactions caused by living things. To reveal the basic mechanisms that control the life of microscopic organisms.

### AI analysis add-on
As a professor of physics and mathematics specializing in Digital Microbiology, I create computational examples and challenges that connect thermodynamic principles. (Thermodynamics) with applications in microbiology laboratories and digital data processing

---

## 1. Detailed calculation example (Solved Advanced Example)

**Topic:** Calculation of heat transfer and work in biological culture systems (Application of the First Law of Thermodynamics)

**Situation:**
Students analyze a small bioreactor system used to grow bacteria. The objective is to control the temperature to be constant in order to achieve optimum growth.

**Required information:**
* **System:** Bioreactor system (Bioreactor)
* **Initial temperature of nutrient ( $T_1$ ):** $37.0^\circ\text{C}$ 
* **Required temperature ( $T_2$ ):** $37.5^\circ\text{C}$ 
* **Volume of solution ( $V$ ):** $5.0 \text{ ลิตร}$ 
* **Heat capacity of solution ( $C_p$ ):** $4.18 \text{ kJ/(kg}\cdot^\circ\text{C)}$ 
* **Flow rate of heat energy to be transferred ( $Q$ ):** $250 \text{ kJ}$ (Energy added to the system)
* **Work done by the system (Work done, $W$ ):** The system requires energy to stir the solution and control the temperature. (Assume that the work used is $W = 50 \text{ kJ}$ )

**Question:**
Calculate the change in internal energy of the system ( $\Delta U$ ) and determine whether the added energy ( $Q$ ) satisfies the first law of thermodynamics.

**Calculation (Solution):**

**Step 1: Calculate the change in internal energy ( $\Delta U$ )**

According to the first law of thermodynamics:
 $$\Delta U = Q - W$$ 

Substitute variable values:
 $$\Delta U = 250 \text{ kJ} - 50 \text{ kJ}$$ 
 $$\Delta U = 200 \text{ kJ}$$ 

**Step 2: Check compliance with thermal energy. (to find the temperature change)**

Even though the question specifies $Q$ and $W$ have arrived, but we can use $\Delta U$ to check the temperature changes that can occur. (using the relationship $\Delta U = m C_p \Delta T$ )

* **Mass of solution ( $m$ ):** Because the problem determines $C_p$ is the heat capacity per unit weight. (which is commonly used in engineering) we must assume the mass of the solution. If we define the system to have mass $m$ (assume $m=1 \text{ kg}$ for ease of calculation)
* **Calculate temperature change ( $\Delta T$ ):**
 $$\Delta U = m C_p \Delta T$$ 
 $$200 \text{ kJ} = (1 \text{ kg}) \times (4.18 \text{ kJ/(kg}\cdot^\circ\text{C)}) \times \Delta T$$ 
 $$\Delta T = \frac{200}{4.18} \approx 47.85 \text{ }^\circ\text{C}$$

**Physical observations and conclusions:**
The $\Delta T = 47.85^\circ\text{C}$ results show that the added energy (Q) is not converted to simply increasing the temperature of the system. But the remaining energy ( $Q - W = 200 \text{ kJ}$ ) is the energy that is transferred out to the environment. (heat loss) and work expended

**Meaning in Digital Microbiology:**
This calculation shows that in controlling biological culture systems The accuracy of temperature control (Thermal Control) does not depend on $Q$ alone But it depends on the management of **work ( $W$ )** that the system needs to work. and consideration **Heat loss (Entropy)** that occurs during energy transfer. This ensures that cell growth meets the conditions set by thermal balance.

---

## 2. 2 PBL (Problem-Based Learning) challenge questions

These problems are designed to allow students to use principles of thermodynamics and mathematics to analyze and design control systems in the context of microbiology laboratories and AI data.

### Challenge 1: Designing a temperature control system to reduce entropy (Second Law Application)

**Context:**
The students were tasked with improving the temperature control system in a cell culture bioreactor used in protein production. The goal is to reduce overall energy loss. (Reduce the entropy of the system) to increase efficiency and reduce energy costs (Energy Efficiency)

**Situation:**
The bioreactor system has the required temperature. $T_{\text{set}} = 37.0^\circ\text{C}$ However, due to the physical limitations of the insulation and the heat transfer process, the temperature of the system tends to fluctuate and heat is lost to the outside environment. (Environment) at the rate of $\dot{Q}_{\text{loss}} = 150 \text{ W}$ per minute.

**Challenge Questions:**
1. Use the principles of the Second Law of thermodynamics to analyze how this bioreactor system increases its total entropy each minute. If heat is lost without work to reduce (Irreversible Process)
2. How will students design a digital control system (Digital Control System) and flow management (using the principles of heat transfer and energy conservation) so that heat loss ( $\dot{Q}_{\text{loss}}$ ) is reduced to no more than $10\%$ of the original value and reduce the net energy loss ( $\Delta S_{\text{system}}$ ) to a minimum.

**Points connected to Digital Microbiology:**
Students must use temperature sensor data (Temperature Sensor Data) and create a system dynamics model (System Dynamics Model) to use AI in deciding to adjust the operation of the Heat Exchanger and Pump to reduce energy loss. and increase the stability of thermal equilibrium (Thermal Equilibrium)

### Challenge 2: Energy balance analysis of cell growth (First and Second Law Application)

**Context:**
in the microbial culture process Energy used in cell growth (Metabolism) is the product of chemical reactions. which involves the transfer of energy

**Situation:**
From analyzing data on bacterial growth in culture medium, students found that:
* The energy uptake rate of cells for synthesis (Energy Uptake Rate, $E_{\text{uptake}}$ ) is $500 \text{ kJ}$ per $1 \text{ g}$ of the increased cell mass.
* The optimal culture temperature ( $T_{\text{opt}}$ ) is $37.5^\circ\text{C}$. 
* The actual measured temperature ( $T_{\text{actual}}$ ) during the experiment was $36.0^\circ\text{C}$

**Challenge Questions:**
1. Use the First Law of thermodynamics to analyze how much net energy ( $E_{\text{net}}$ ) is converted into the internal energy of the cell. What is the relationship between energy (internal heat) and energy lost in the form of ambient heat ( $\Delta Q$ )? When cells try to balance the temperature outside
2. Use the principle of entropy and the second law. To evaluate whether the temperature change from How does $37.5^\circ\text{C}$ go to $36.0^\circ\text{C}$ affect the organization of molecules within cells and metabolism? How will students use this information to adjust culture parameters (e.g., rate of nutrient addition? or gas flow rate) to control the entropy state of the system as desired?

**Points connected to Digital Microbiology:**
Students must use biological data and combine it with physics models. To understand how thermodynamic conditions affect the growth rate of cells (Growth Rate) and the production of biological substances. (Bioproducts), which is the basis for creating AI models for predicting biological products (Predictive Modeling).

## 9.5 Thermodynamics technology in digital microbiology

Because you did not specify the original physics content. I will create physics lectures that are linked to modern microbiology. and improve it to have the academic depth you desire. Emphasis is placed on using elegant language and emphasizing connections with microbiological research.

***

**Improving physics content into the context of microbiology**

Basic physics principles are not just a set of mathematical equations. Rather, it is a structural framework that determines the behavior of the system at all levels. From the atomic level to the macro level This is of great importance in understanding microbiological phenomena. Energy transfer study (Thermodynamics) and thermodynamics of biological systems, such as microbial metabolism (Metabolism) and control of the balance of living things. Homeostasis is based on the laws of thermodynamics that govern energy changes in closed systems. Understanding phase transitions and fluid dynamics is therefore key to explaining the mechanisms of nutrient transport and the movement of molecules within cell membranes of bacteria and microorganisms. This is the basis for analyzing their survival mechanisms and responses to the environment.

In the context of modern microbiology We can extend these physics concepts to the study of nano- and microscale phenomena. To understand the formation of biofilm, which is a complex and highly dynamic structure. Biofilms are a clear example of the application of the principles of thermodynamics and fluid dynamics. To determine how the accumulation of organic matter and the amount of fluid affect the growth rate (Growth Kinetics) and communication between cells. (Intercellular Communication) Measurement of mass transfer (Mass Transfer) and diffusion (Diffusion) of reactants and products of biochemical reactions. Physics-based models are therefore required to provide a quantitative understanding of the efficiency of metabolic processes.

Therefore, integration between physics and microbiology is essential to drive advanced research today. Researchers can use physics tools such as spectroscopy to analyze the molecular structure and dynamics of membrane proteins and lipids. Or use Statistical Mechanics to predict the behavior of large microbial populations in Microbial Ecology. This link allows us to turn biological observations into accurate quantitative models. This allows for advances in bioprocess engineering and the development of new, more specific antibiotics.

### AI analysis add-on
**1. Detailed calculation example (Solved Advanced Example)**

**Topic:** Calculation of the diffusion rate of nutrients in a microfluidic system (Diffusion Rate in Microfluidic System)

**Situation:** Students conduct experiments in a microbiology system. (Microfluidics) to study the diffusion of nutrients (Nutrient Solution) into bacterial cells in narrow channels. (Microchannel) The culture temperature is $37.0^\circ\text{C}$ 

**Required information:**
* Bacterial cell density ( $\rho$ ): $1.5 \times 10^{12} \text{ cells/mL}$ 
* Average size of bacterial cell ( $r$ ): $2.0 \ \mu\text{m}$ (defined as spherical)
* Initial nutrient concentration ( $C_0$ ): $100 \ \text{mM}$ 
* Destination nutrient concentration ( $C_L$ ): $50 \ \text{mM}$ 
* Diffusion coefficient of nutrients in liquids ( $\text{D}$ ): $5 \times 10^{-10} \ \text{m}^2/\text{s}$ (a value that depends on the temperature and viscosity of the medium)

**Question:** Calculate the time it takes for a nutrient to diffuse to reach its final concentration ( $t$ ) using the assumptions of the Simplified 1D Diffusion Model.

**Formula used:**
 $$t = \frac{r^2}{2D} \ln\left(\frac{C_0}{C_L}\right)$$ 

**Calculations:**

1. **Substitute variable value:**
 * $r = 2.0 \times 10^{-6} \ \text{m}$ (convert $\mu\text{m}$ to $\text{m}$ )
 * $D = 5 \times 10^{-10} \ \text{m}^2/\text{s}$ 
 * $C_0 = 100 \ \text{mM}$ 
 * $C_L = 50 \ \text{mM}$

2. **Calculate the concentration ratio:**
 $$\ln\left(\frac{C_0}{C_L}\right) = \ln\left(\frac{100}{50}\right) = \ln(2) \approx 0.6931$$ 

3. **Calculate the value $r^2$ :**
 $$r^2 = (2.0 \times 10^{-6} \ \text{m})^2 = 4.0 \times 10^{-12} \ \text{m}^2$$ 

4. **Calculate time ( $t$ ):**
 $$t = \frac{4.0 \times 10^{-12} \ \text{m}^2}{2 \times (5 \times 10^{-10} \ \text{m}^2/\text{s})} \times 0.6931$$ 
 $$t = \frac{4.0 \times 10^{-12}}{10 \times 10^{-10}} \times 0.6931$$ 
 $$t = 0.04 \times 0.6931$$ 
 $$t \approx 0.027724 \ \text{s}$$ 

**Answer:** The time it takes for a nutrient to diffuse to reach its concentration at its destination is approx. $0.0277$ seconds

***

**2. 2 PBL (Problem-Based Learning) challenge questions for students**

**Challenge Problem 1: Predictive Modeling using AI for Cell Density**

**Context:** The lab uses digital microscopy to image bacterial growth in culture medium and uses AI (e.g. Convolutional Neural Networks - CNN) to analyze images to estimate cell density and pigment density in real time.

**Question:**
Students will design and develop a machine learning (ML) model to predict the growth rate of bacterial populations in culture fluids. Using image data from a microscope recorded at different time periods (Time-series image data)

**Mission:**
1. **Data collection:** Determine how to collect the appropriate dataset for training the model (e.g. measuring the area occupied by cells).
2. **Modeling:** Design the architecture of a convolutional neural network (CNN) to process images and extract important features (Feature Extraction) of cell density.
3. **Physical Analysis:** Describe the numerical relationship between changes in cell density (Pixel Intensity) and actual biological changes (Exponential Growth Kinetics) and show how this information can be used to calculate proliferation rates ( $\mu$ ).
4. **Interpretation of results:** Analyze the physical and mathematical limitations of the generated AI model and compare the accuracy of the model with the basic mathematical model (such as Logistic Growth Model).

***

**Challenge 2: Optimizing Flow and Temperature Control in Microfluidics**

**Context:** Bacterial cultivation in microbiological systems requires precise control of temperature and flow rate. This ensures that the culture conditions are consistent and can simulate large-scale biological conditions in vitro.

**Question:**
Students will design an Integrated Control System for a small microbiology system to increase culture efficiency.

**Mission:**
1. **Fluid Dynamics Modeling:** Create derivative models. (Differential Equations) that describe the flow of liquids through narrow channels (Laminar Flow) by including the effects of viscosity (Viscosity) and temperature differences (Temperature Gradient) as well.
2. **Parameter configuration:** Configure required physical parameters (e.g. flow rate $Q$ , temperature difference $\Delta T$ , thermal coefficient) and indicate how changing these parameters affects the cell growth rate. (connected with the Arrhenius equation or the diffusion equation)
3. **Control System Design:** Design a control algorithm (PID Controller) to maintain the culture temperature within a specified range ( $37.0 \pm 0.1^\circ\text{C}$ ) and control the flow rate ( $Q$ ) constant so that the diffusion of nutrients meets the conditions specified by the fluid dynamics model.
4. **Risk Assessment:** Analyze that if there is a slight temperature or flow rate discrepancy How are the biological effects different from those seen in a test tube? and propose solutions with digital control systems.

### 9.5.1 Smart Incubators and IoT

The incubator is the heart of the microbiology laboratory. Modern incubators (Smart Incubators) incorporate **IoT (Internet of Things)** technology:

* **High Accuracy Sensor:** Accurately and continuously measures temperature, humidity, CO2, and O2.
* **Cloud connection:** Data is sent to the cloud in real time. Researchers can monitor the incubator's conditions through a smartphone application at any time.
* **Alert System:** If the temperature goes out of the specified range (such as a power outage or a cabinet door stuck open), the system will send a notification immediately. เพื่อป้องกันความเสียหายต่อตัวอย่างที่มีค่า


### 9.5.2 AI ในการควบคุมและทำนายอุณหภูมิ

Traditional temperature control systems (such as PID controllers) may overshoot temperature swings when conditions change suddenly. Using **AI and Machine Learning** to help control:

* **Predictive Control:** AI can learn the incubator's energy usage patterns and researchers' door-opening behavior to "predict" and adjust heating in advance. ลดการแกว่งของอุณหภูมิ
* **Dynamic Optimization:** AI can dynamically adjust the temperature profile to match the growth curve of microorganisms, such as providing high temperatures during the log phase to accelerate cell division. and reduce the temperature during the stationary phase to maintain cell viability.


### 9.5.3 Cryopreservation และ Digital Twin

**Cryopreservation** is the preservation of cells or tissues at very low temperatures (such as in liquid nitrogen -196°C) to stop all biological processes. The main problem is the formation of ice crystals that can pierce cell membranes.

* **Digital Twin (digital twin):** Researchers created a computer model of the cell (Digital Twin) and simulated heat and mass transfer processes. (น้ำและสารไครโอโพรเทกแทนต์) ในระหว่างการแช่แข็ง
* **AI Optimization:** Use AI to find the most appropriate "Cooling rate" for each type of cell. This is done by allowing the cells to lose enough water that ice crystals do not form inside the cells. แต่ไม่สูญเสียน้ำเร็วเกินไปจนเซลล์เหี่ยวและตาย

## 9.6 Applied Physics Tri-Integration: Microbiology, Environment, and Home Economics (Applied Physics Tri-Integration)
Heat and Thermodynamics describes the transmission of heat energy and the expansion and change of state of matter under radiation.

### Applications in microbiology (Microbiology Application)
Killing pathogenic microorganisms with the heat and humidity of saturated steam under high pressure in an autoclave and the thermal conditions of the polymerase chain reaction (PCR).

### Applications in environmental science (Environmental Science Application)
Analysis of the thermodynamic mechanism of the Urban Heat Island (UHI) phenomenon, which occurs due to differences in the resistive heat capacity and radiation absorption of materials in cities and non-urban areas. as well as the infrared radiation energy of greenhouse gases in the atmosphere.

### Home Economics Application
Heat transfer in food by conduction, conduction, and heat radiation in the oven. As well as evaluating the thermal insulation property of clothing fabrics, it is calculated in the unit Clo (Clo Unit), which is used to measure the thermal density of fabrics.

### AI analysis add-on
This is a computational analysis and summary according to academic standards:

## 1. Detailed calculation example (Solved Advanced Example)

Example 9.3 A winter coat made from synthetic fibers 1.2 cm thick has a coefficient of thermal conductivity of the fabric. $k = 0.045 \text{ W/m}\cdot\text{K}$ Calculate the rate of heat loss per skin cross-sectional area ( $Q/A\cdot t$ ) of the body if the skin temperature of the body is $37.0^{\circ}\text{C}$ and the outside weather is $7.0^{\circ}\text{C}$ 

How to do it: From Fourier's Law of Heat Conduction, the spatial heat loss rate is calculated from
 $$\frac{Q}{A \cdot t} = \frac{k\Delta T}{d} \quad\quad\quad\quad (9.14)$$ 
 where $k$ is the thermal conductivity coefficient, $\Delta T$ is the temperature difference, and $d$ is the thickness of the fabric sheet.
 Replace the values $k = 0.045 \text{ W/m}\cdot\text{K}$ , $\Delta T = 37.0 - 7.0 = 30.0 \text{ K}$ and $d = 1.2 \text{ cm} = 0.012 \text{ m}$ 
 $$\frac{Q}{A \cdot t} = \frac{0.045 \times 30.0}{0.012} = \frac{1.35}{0.012} = 112.5 \text{ W/m}^2$$ 
 That is, the rate of heat loss through the winter coat per area is 112.5 watts per square meter.

## 2. 2 PBL (Problem-Based Learning) challenge questions

### Challenge 1: Simulating heat accumulation on concrete floors and cooling of large city buildings.
**Situation:** The expansion of city planning has caused the forest area to decrease to the point where heat accumulation is higher than normal. $4.5^{\circ}\text{C}$ in the evening 
**Task:** Have students calculate the heat energy stored per day in a mass concrete road block. $5.0 \times 10^3 \text{ kg}$ (specific heat capacity $c = 880 \text{ J/kg}\cdot\text{K}$ ) and analyze the impact on the ecosystem.

### Challenge 2: Calculating the thermal resistance performance of fabric for workers in low-temperature freezers.
**Situation:** A frozen seafood processing factory provides innovative, temperature-resistant cold-proof clothing. $-20^{\circ}\text{C}$ 
**Task:** Have students calculate the minimum thickness of insulation needed to maintain the employee's body temperature with a lower heat loss rate. $50 \text{ W/m}^2$ 


## 9.7 Exercises at the end of the chapter (revised)

Please attach the physics lecture content that you would like to improve. So that I can continue to improve it to have academic depth and connect it to modern microbiology research correctly and most appropriately according to my expertise.

Once the content has been received I will improve it to make it elegant. Use proper terminology. and emphasizes the synthesis of knowledge from a physics perspective to explain biological phenomena at the molecular and complex systems level of microbiology research.

### AI analysis add-on
As a professor of physics and mathematics with expertise in Digital Microbiology, I would like to present some examples of problems and calculations that connect physics and mathematics principles with digital microbiology data analysis as follows:

***

### 1. Detailed calculation example (Solved Advanced Example)

**Topic:** Analysis of flow rate and mass transfer (Mass Transfer) in a continuous flow bioreactor system (Continuous Flow Bioreactor).

**Situation:** Researchers are studying bacterial growth in a flow-feed Bioreactor system. (Flow-through system) to maintain uniformity of culture conditions.

**Required information:**

* **Food flow rate ( $Q$ ):** $150 \text{ ml/min}$ 
* **Initial cell density ( $C_0$ ):** $5 \times 10^6 \text{ cells/ml}$ 
* **Average cell size ( $V_{\text{cell}}$ ):** $2.0 \times 10^{-15} \text{ m}^3$ (used to represent cell volume)
* **Culture temperature ( $T$ ):** $37.0^\circ \text{C}$ 
* **Specific growth rate ( $\mu$ ):** $0.35 \text{ hr}^{-1}$ (rate of cell proliferation per unit time)
* **Assumptions:** The system is Batch type in terms of volume. But there is a continuous flow.

**Question:** Calculate the predicted cell concentration ( $C(t)$ ) over time. $60 \text{ นาที}$ using the population growth equation (Exponential Growth Model) and evaluating the mass transfer rate (Mass Transfer Rate).

**Calculations:**

**Step 1: Calculate the time ( $t$ ) in hours**
 $$t = 60 \text{ นาที} = 1.0 \text{ ชั่วโมง}$$ 

**Step 2: Calculate cell concentration according to the exponential growth model**
Population growth formula:
 $$C(t) = C_0 \cdot e^{\mu t}$$ 

Substitute the value:
 $$C(1.0 \text{ hr}) = (5 \times 10^6 \text{ cells/ml}) \cdot e^{(0.35 \text{ hr}^{-1} \times 1.0 \text{ hr})}$$ 
 $$C(1.0 \text{ hr}) = (5 \times 10^6) \cdot e^{0.35}$$ 
 $$e^{0.35} \approx 1.419$$ 
 $$C(1.0 \text{ hr}) = (5 \times 10^6) \times 1.419$$ 
 $$C(1.0 \text{ hr}) = 7.095 \times 10^6 \text{ cells/ml}$$ 

**Results:**
After 60 min, the predicted cell concentration was $7.095 \times 10^6 \text{ cells/ml}$ 

**Step 3: Evaluate the biomass mass flow rate**
The biomass flow rate ( $\dot{M}_{\text{biomass}}$ ) is calculated from the volume flow rate ( $Q$ ) and the changing cell density:

* **Volume of liquid flowing per minute ( $Q_{\text{m}^3/\text{min}}$ ):** $150 \text{ ml/min} = 0.00015 \text{ m}^3/\text{min}$ 
* **Mass of flowing cells per minute ( $\dot{M}_{\text{cells}}$ ):**
 $$\dot{M}_{\text{cells}} = Q \times C(t) \times V_{\text{cell}}$$ 
 (Convert $Q$ units to $\text{m}^3/\text{hr}$ to be consistent with $\mu$ )
 $Q = 150 \text{ ml/min} \times 60 \text{ min/hr} = 9000 \text{ ml/hr} = 0.009 \text{ m}^3/\text{hr}$ 

 **Mass flow rate of the cell:**
 $$\dot{M}_{\text{cells}} = (0.009 \text{ m}^3/\text{hr}) \times (7.095 \times 10^6 \text{ cells/ml}) \times (2.0 \times 10^{-15} \text{ m}^3/\text{cell})$$ 
 $$\dot{M}_{\text{cells}} = 1.277 \times 10^{-10} \text{ kg/hr}$$

**Conclusion:** This calculation shows that even though the system has continuous flow, But the physics of growth and mass transfer relationships still determine the microbiological dynamics that must be applied to the design of food temperature and flow rate control systems.

***

### 2. PBL (Problem-Based Learning) challenges

#### Challenge 1: Data Error Modeling

**Context:** The research team used Digital Microscopy and AI to estimate the Biomass Density within the Bioreactor in real time using Image Segmentation and AI estimation (Machine Learning Model).

**Problem:** Cell density data obtained from AI has errors, which affects harvesting decisions and production process control.

**Missions for students:**

1. **Error Modeling:** Have students design and create mathematical models (such as polynomial regression or random error analysis) to explain the relationship between culture temperature ( $T$ ), feed flow rate ( $Q$ ), and the discrepancy that occurs with AI-measured density values ( $\Delta C_{\text{AI}}$ ).
2. **Optimization (Optimization):** Use the created model. to propose the most appropriate set of parameters ($T$ and $Q$ values) So that the AI data discrepancy is as low as possible (Minimum $\Delta C_{\text{AI}}$ ) under the given growth conditions.
3. **Physics Applications:** Explain which physics factors (e.g., nutrient diffusion, thermal conductivity) have a direct impact on the inaccuracy of measured data. and presents guidelines for improving Bioreactor design to reduce such physical effects.

**Emphasis on skills:** Advanced statistical applications, physics modeling, AI data integration, discrepancy analysis.

#### Challenge 2: Design a thermodynamic control system for maximum efficiency. (Thermodynamic Control System Design)

**Context:** In microbial cultures that require precise temperature control (e.g., production of specific proteins), temperature inhomogeneity can lead to changes in metabolic rate and product quality.

**Problem:** Students must design a physics control system to maintain the temperature of the Bioreactor at maximum stability (Stability) using the principle of heat transfer (Heat Transfer).

**Missions for students:**

1. **Thermal Equilibrium Analysis:** Determine the physical equation for heat transfer ( $Q$ ) within the Bioreactor system, considering the rate of heat transfer through the wall. and the rate of heat transfer through the fluid (Convective Heat Transfer)
2. **Controller Design:** Design a PID (Proportional-Integral-Derivative) control algorithm that can control a constant temperature ( $T_{\text{setpoint}}$ ) within a specified tolerance ( $\Delta T \le 0.1^\circ \text{C}$ ) by considering the initial temperature of the system ( $T_{\text{initial}}$ ) and the heat transfer capacity of the culture medium.
3. **Simulation (Simulation):** Create a computer model. (Computational Model) to simulate the response of the control system to external changes (such as increasing the metabolic load of the cell) and to evaluate the thermodynamic stability of the designed system.

**Emphasis on Skills:** Fluid Mechanics (Fluid Dynamics), Thermodynamics (Thermodynamics), System Control (Control Theory), Dynamic Modeling (Dynamic Modeling)

### Exercises according to OBE guidelines

**Expected learning outcomes:** Students will be able to calculate heat transfer. Apply the laws of thermodynamics in biological systems. and explain how the intelligent heating control system works.

1. **(New)** 100 liter incubator (assuming the cabinet is full of air Air density 1.2 kg/m $^{3}$ , specific heat capacity of air 1000 J/kg·K) To increase the temperature from 25°C to 37°C, calculate the amount of heat (Q) that the heater must supply to the air in the cabinet.
2. **(New)** In the autoclave sterilization process, steam at 121°C transfers heat to 1 liter of liquid culture medium (mass 1 kg, c = 4,184 J/kg·K) at an initial temperature of 20°C until the temperature of the culture medium is 121°C. Calculate the heat energy absorbed by the culture medium.
3. **(New)** Explain the advantages of using an IoT incubator with sensors that send data to the cloud. This is compared to traditional incubators that require researchers to manually record the temperature.


### Skills training according to STEAM Education guidelines

**Activity: Design an intelligent temperature control system as well. Microcontroller**

* **Technology & Engineering:** Have students use a microcontroller board (such as Arduino or ESP32) connected to a temperature sensor (such as DS18B20) and a relay to control a small fan or heater. Write a program to read temperature values and control the device to maintain the temperature within the range of 30-32°C.
* **Math & Science:** Have students fine-tune control parameters (e.g. try writing a simple PID system) to reduce temperature fluctuations (overshoot) and draw graphs showing temperature changes over time.


### Exercises according to PBL guidelines

**Problem Scenario:** You are a laboratory manager for a pharmaceutical company that has to store millions of baht worth of rare cell lines in ultra-low temperature freezers (-80°C). Over the weekend there was a power outage and the power supply failed. Raise the temperature of the freezer to -20°C for 12 hours.

* **Leading question:**
 1. According to thermodynamic principles By what mechanism does heat transfer into the freezer?
 2. An increase in temperature from -80°C to -20°C will affect the formation of ice crystals within the cell. How does intracellular ice formation work and why is it dangerous?
 3. If your lab installs a freezer system with **IoT and AI Predictive Maintenance**, how can it help prevent or mitigate this event (e.g. alerts, predicting the time it will take for temperatures to reach a critical point)?
 4. You will use the **Digital Twin** concept to simulate this outage scenario. And how can we assess the damage that may occur to cells without having to thaw real cells for testing?

---


### Chapter References

1. **Young, H. D., & Freedman, R. A.** (2020). *University Physics with Modern Physics* (15th ed.). Pearson. (Chapter 17-20: Thermodynamics).
2. **Mazur, P.** (1970). Cryobiology: The freezing of biological systems. *Science*, 168(3934), 939-949.
3. **Bollen, B., et al.** (2020). The Internet of Things in the laboratory: A review. *Lab on a Chip*, 20(24), 4500-4515.
4. **Schrödinger, E.** (1944). *What is Life? The Physical Aspect of the Living Cell*. Cambridge University Press. (The link between entropy and life).
5. **Grieu, S., et al.** (2011). Intelligent control of a solar incubator for poultry in developing countries. *Solar Energy*, 85(11), 2686-2698. (Principles of smart thermal control).
6. **Pegler, K., et al.** (2018). Advanced thermal management systems for smart buildings and laboratories. *Energy and Buildings*, 169, 1-15.