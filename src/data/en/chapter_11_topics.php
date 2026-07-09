<?php

// Auto-generated from Markdown
$chapter_11_topics = [
    [
        'chapter_title' => 'Optics and Bioimaging Technologies (Optics and Bioimaging Technologies)',
        'title' => 'Introduction: Light and the Microscopic World',
        'description' => 'Discovering the microbial world begins with understanding the fundamental properties of light and its interactions with matter. which is the cornerstone of the science of physics Especially <b>Optics</b> which acts as a bridge between physical phenomena and vision. The development of the microscope was not just a mechanical invention. Rather, it is the application of optical principles to expand the limits of human perception. and is the starting point for the study of nanoscale and microscopic structures.

Optics can be divided into different mathematical concepts. Each field provides insights into biological imaging. Geometrical Optics focuses on the study of light rays traveling, reflection, and refraction, which are basic principles in lens design and traditional imaging, while Physical Optics studies the behavior of light as waves, such as interference phenomena. (Interference), Diffraction (Diffraction) and Polarization Polarization is a necessary mechanism to understand the interaction of light with biological samples. To increase the resolution and sharpness of the image (Resolution)

Today, advances in bioimaging technology have greatly surpassed the limits of traditional optics. By integrating physics principles with advanced techniques such as the use of fluorescence. Fluorescence Microscopy, Electron Microscopy, and High Resolution Optical Imaging Super-resolution Imaging uses an understanding of electromagnetic dynamics and quantum mechanics to control and analyze the interactions between light and microbial molecules. Incorporating artificial intelligence (AI) into image analysis allows filtering and interpretation of highly complex image data from different dimensions. To find hidden biological patterns This reinforces that understanding the physics of light is key to uncovering the secrets of biological systems at the microscopic level.

## 2. Two PBL (Problem-Based Learning) challenges for students.

These problems are designed to allow students to apply their knowledge of physics (Optics) and mathematics (Data Analysis) in the context of microbiology data processing using AI.

### Challenge 1: Increasing Contrast with Physical Optics (Phase Contrast Application)

<b>Laboratory context:</b> Students study the distribution of *E. coli* bacterial cells in culture media. It uses a standard light microscope (Geometrical Optics), which produces images with limited clarity.

<b>Problem situation:</b>
The research team wants to study the internal structure of bacterial cells. which are structures that are not visible to the naked eye (such as changes in the density of proteins within cells) so that AI can be used to more accurately classify strains (Strain Identification) They decided to use the technique. <b>Phase-Contrast Microscopy</b> (which relies on the principles of Physical Optics to see the difference in phase of light)

<b>Challenge Questions:</b>
1. Explain the physical differences between the uses <b>Geometrical Optics</b> and <b>Physical Optics</b> in the context of cell imaging.
2. If students find that the images obtained from a standard microscope have limited resolution $357 \\text{ nm}$ (From the example calculation) Explain how using Phase-Contrast Microscopy expands the resolution limits of the data sent to the AI ​​system in terms of increasing Signal-to-Noise Ratio (SNR) of intracellular structures
3. Propose a method for determining the most appropriate physical parameters (e.g. NA, $\\lambda$ ) values. to make photography Phase-Contrast Able to transmit high-resolution data and contain sufficient phase information for training AI models in species classification.

### Challenge 2: Big data processing and quality assessment with AI (Digital Microbiology)

<b>Laboratory context:</b> The Digital Microbiology Lab uses high-resolution (i.e. super-resolution) microscopy that can create an Image Dataset of thousands of microbial cells per experiment. to be fed into artificial intelligence (AI) models to automatically analyze growth rates and infections

<b>Problem situation:</b>
The AI data analysis team found that the model used to analyze the growth rate of bacterial cells from microscopic images had lower accuracy than expected. This is especially true when processing images with different lighting conditions. (Illumination Variation) and noise (Noise) caused by Physical Optics

<b>Challenge Questions:</b>
1. From the perspective of Digital Microbiology, explain how noise caused by imperfections in light waves and diffraction effects affect the accuracy of microbial population growth analysis? (Connect knowledge of Physical Optics with image processing)
2. Design a mathematical process (Algorithm) used to separate the signal (Signal) of microbial cells from noise (Noise) based on physics principles, such as using a filter (Filter) on light frequencies (Frequency Domain Filtering) to improve the quality of image data before feeding it into the AI model.
3. To determine the most appropriate AI processing parameters (such as Thresholds or Weighting Factors) What physics factors (e.g. NA, $\\lambda$ ) should the team consider in addition to biological information? To ensure that AI\'s decisions are scientifically reliable (Scientific Validity)?',
        'summary_table' => '',
        'examples' => [
            '**Topic:** Calculating the resolution limit (Resolution Limit) of a microscope under the principles of physical optics (Physical Optics).

**Context:** In biological imaging Image sharpness (Resolution) is limited by the physical limit of light (Diffraction Limit), which can be calculated using Abbe\'s equation.

**Question:**
Suppose we use a magnifying microscope. $M$ and the optical resolution of the lens (Numerical Aperture, NA) $\\text{NA}$ to determine the limit of visible image resolution ( $\\text{d}$ ).

**What is required:**
1. Magnification power of the microscope ( $M$ ) = 1000 times
2. Optical resolution of the lens (Numerical Aperture, $\\text{NA}$ ) = 1.4 (represents the ability to collect light)
3. Wavelength of light used ( $\\lambda$ ) = 500 nanometers ( $500 \\times 10^{-9}$ meters)

**What needs to be calculated:**
Calculate the smallest resolution limit ( $\\text{d}$ ) at which microbiological components can be separated (Resolution Limit).

**How to do it:**

**Step 1: Use Abbe\'s resolution limit equation**
The resolution limit ( $\\text{d}$ ) is determined by the formula:
 $$\\text{d} = \\frac{\\lambda}{\\text{NA}}$$ 

**Step 2: Substitute variable values**
 $$\\text{d} = \\frac{500 \\times 10^{-9} \\text{ m}}{1.4}$$ 

**Step 3: Calculate results**
 $$\\text{d} \\approx 357.14 \\times 10^{-9} \\text{ m}$$ 
 $$\\text{d} \\approx 357.14 \\text{ nm}$$ 

**Results and interpretation:**
The resolution limit that this microscope system can measure is approx. $357.14$ nanometers

**Physical Analysis:**
This result shows that Even if we use high magnification ( $M=1000$ ), our ability to physically differentiate microorganisms is limited by the behavior of light. (Diffraction) according to the principles of physical optics. If you want to increase the resolution in microbial analysis, make it smaller than this. Scientists need to use advanced techniques, such as using high-resolution lasers. Super-resolution microscopy or the use of other electromagnetic frequencies (such as STED or STORM) push the limits of traditional geometric optics.

---',
        ],
        'exercises' => [
            'โจทย์ปัญหาท้าทาย PBL เพิ่มเติมมีอยู่ในระบบ E-learning'
        ]
    ],
    [
        'title' => 'Nature of light',
        'description' => 'Light is a fundamental phenomenon in physics that is explained by the concept of electromagnetic waves. (Electromagnetic Wave) which can travel through a vacuum at the speed of light ( $c \\approx 3 \\times 10^8$ meters per second). The properties of this wave are determined by two important parameters: wavelength ( $\\lambda$ ) and frequency ( $f$ ) with a mathematical relationship: $c = f\\lambda$ Understanding this relationship is the foundation of spectroscopic analysis. (Spectroscopy), which is an important tool for studying the interaction between light and matter.

However, from the point of view of quantum mechanics Light is not only waves. But it also exhibits properties as a particle of energy called a photon, which is the basic unit of interaction between light and matter. The energy of a photon ( $E$ ) is related to the frequency of light according to Planck\'s equation ( $E = hf$ ), where $h$ is Planck\'s constant. This property indicates that the energy of light is quantized, an important principle that explains absorption, emission, and glow. How does (Fluorescence) occur in biological systems? Changes in the electronic energy level in living molecules when exposed to photons of a specific frequency. This will lead to the release of photons of different wavelengths. This is the main mechanism used in biochemical structure analysis in microbiology.

In the context of modern microbiology and biophysics The properties of photons are critical for studying biochemical phenomena such as the fluorescence of biomolecules. (Bio-luminescence) or detection of organic substances under a fluorescence microscope. (Fluorescence Microscopy) Understanding how photons of specific energies can trigger electron transitions in DNA, protein, or biological pigment molecules affects the quantitation and purity of living organisms. Therefore, it is the key to the development of advanced bioanalytical techniques. To be able to analyze molecular interactions at the cellular and microbial level with more precision and depth.

## 2. PBL (Problem-Based Learning) challenges

These challenges are designed to help students integrate knowledge of the quantum physics of light with data management and microbiology laboratory experiments.

### Challenge 1: Image Quality and Signal Processing Control

<b>Situation:</b> Researchers are using a fluorescence microscope. (Fluorescence Microscope) to create images of bacterial cells. Data processing of this image must consider the resolution of the detected light (Wavelength) and the energy of the photons (Photon Energy) that affect the noise.

<b>Challenge Questions:</b>
1. If researchers want to increase the resolution of distinguishing between structures within a cell (such as cell membranes) by using shorter wavelength light (such as changing from $550 \\text{ nm}$ to $450 \\text{ nm}$ ), they will have to calculate the change in light frequency using the relationship $c = f\\lambda$ and state how this change in frequency affects the practical increase in image resolution?
2. Suppose that changing this wavelength changes the energy of the photons hitting the cell. (where the frequency of light remains constant) Explain how this increase in energy is related to the glowing effect. (Fluorescence) and how is this relationship important in determining the sensitivity value? (Sensitivity) in image processing with AI (AI-based image processing)?

<b>Learning focus:</b> Linking $\\lambda$ , $f$ , $c$ to the operation of lenses and resolution limits, including a basic understanding of $E=hf$ that is the heart of biological signal detection

### Challenge 2: Luminescence enhancement and heat control (Fluorescence Efficiency and Thermal Control)

<b>Situation:</b> In culturing microorganisms to produce metabolites. (Metabolites) Researchers found that the luminescence efficiency of cells dropped significantly when the culture temperature exceeded the critical temperature because heat energy affects the structure of the molecule and the mechanism of energy conversion of photons.

<b>Challenge Questions:</b>
1. Analyze that the temperature increase from $37^\\circ\\text{C}$ is $45^\\circ\\text{C}$ affecting the frequency ( $f$ ) and energy ( $E$ ) of photons emitted by the glow process. (Fluorescence) by considering the relationship of temperature and molecular mechanics. (Assuming that the change in photon energy is related to the kinetic energy of the molecule)
2. If researchers want to maintain a constant fluorescence efficiency (maintain the given $E$) despite increasing temperature. Researchers should adjust the optical parameters. (wavelength $\\lambda$ ) or electrical control (frequency $f$ ) to compensate for thermal effects. And explain the physics reasoning behind that decision?

<b>Learning focus:</b> Application of quantum principles (Planck\'s relation) to understand the interaction between the energy of light and biological systems (Molecular dynamics) and decision making to control physical variables in a microbiological experimental environment.',
        'summary_table' => '',
        'examples' => [
            '**Situation:** Digital Microbiology researchers are analyzing the wavelengths of light emitted by fluorescence. (Fluorescence) of a type of bacterial cell. To evaluate the ability to distinguish spectral differences in pigments (Spectral differentiation) by specifying Planck\'s constant ( $h$ ) and the speed of light ( $c$ ).

**Required information:**
1. Speed of light in vacuum ( $c$ ) = $3 \\times 10^8 \\text{ m/s}$ 
2. Planck\'s constant ( $h$ ) $\\approx 6.626 \\times 10^{-34} \\text{ J}\\cdot\\text{s}$ 
3. Researchers measured that the photon involved in a cell\'s glow has an energy ( $E$ ) equal to $4.5 \\times 10^{-19} \\text{ J}$. 

**Question:** Calculate the frequency ( $f$ ) and wavelength ( $\\lambda$ ) of the light involved in that glow. and compare the results with the range of visible light (Visible light)

**How to do it:**

**Step 1: Calculate the frequency ( $f$ )**
We use the relationship of photon energy to frequency:
 $$E = hf$$ 
So:
 $$f = \\frac{E}{h}$$ 
 $$f = \\frac{4.5 \\times 10^{-19} \\text{ J}}{6.626 \\times 10^{-34} \\text{ J}\\cdot\\text{s}}$$ 
 $$f \\approx 6.792 \\times 10^{14} \\text{ Hz}$$ 

**Step 2: Calculate the wavelength ( $\\lambda$ )**
We use the relationship of the speed of light with frequency and wavelength:
 $$c = f\\lambda$$ 
So:
 $$\\lambda = \\frac{c}{f}$$ 
 $$\\lambda = \\frac{3 \\times 10^8 \\text{ m/s}}{6.792 \\times 10^{14} \\text{ Hz}}$$ 
 $$\\lambda \\approx 4.41 \\times 10^{-7} \\text{ m}$$ 

**Step 3: Convert units to nanometers (nm)**
Because $1 \\text{ m} = 10^9 \\text{ nm}$ 
 $$\\lambda = 4.41 \\times 10^{-7} \\text{ m} \\times \\frac{10^9 \\text{ nm}}{1 \\text{ m}}$$ 
 $$\\lambda \\approx 441 \\text{ nm}$$ 

**Summary of results:**
The frequency of light involved is $6.792 \\times 10^{14} \\text{ Hz}$ and the wavelength is $441 \\text{ nm}$ 

**Microbiological analysis:**
The calculated wavelength is $441 \\text{ nm}$ which is in the range of ultraviolet light (UV) and invisible light (Visible light), which confirms that the fluorescence process occurring in this sample is an optical phenomenon that can be measured using imaging techniques in the microbiology laboratory (Digital Microscopy).

---',
        ],
        'exercises' => [
            'โจทย์ปัญหาท้าทาย PBL เพิ่มเติมมีอยู่ในระบบ E-learning'
        ]
    ],
    [
        'title' => 'Reflection and Refraction',
        'description' => 'Please send me the physics lecture content that you would like to improve.

Once you have sent the content I will make improvements according to the following criteria. To get a message that has academic depth (Academic Depth) by emphasizing the use of elegant language. and connect physics concepts with the context and research of modern microbiology in a natural and profound way.

<b>I am ready to perform my duties as a Thai language expert and university teacher</b>

## 2. PBL (Problem-Based Learning) challenges

### Challenge 1: Improving the efficiency of microscopic image processing with AI (AI-Enhanced Microscopic Data Processing)

<b>Context:</b>
Microbiology laboratories use digital microscopes to measure the cell size and shape of bacteria grown in media of varying viscosity. Traditional imaging analysis is time consuming and prone to manual measurement errors.

<b>Question:</b>
Design and develop an artificial intelligence system (AI Model) to analyze microscopic images of microbial cells. and use physics-mathematics data to improve the accuracy of size and growth rate measurements.

<b>What students must do:</b>
1. <b>Data Generation:</b> Create a dataset of thousands of microscopic images. By controlling physical variables such as the resolution of the lens. (Magnification), culture temperature (Temperature), and viscosity of the culture medium (Viscosity)
2. <b>Model Development:</b> Develop a deep learning algorithm (Deep Learning) so that AI can determine cell size (Cell Size) and growth rate (Growth Rate) directly from images.
3. <b>Physical Analysis:</b> The AI results are compared with the mathematical model of diffusion rate calculated from physics equations. To identify relationships between physical variables and biological outcomes. and propose ways to reduce the risk

### 11.3.1 Reflection

When light hits the surface of the boundary between two media, Some of the light will be reflected back into the original medium.
* <b>Law of reflection:</b> Angle of incidence = Angle of reflection.

### 11.3.2 Refraction

When light travels through different mediums (for example, from air to water or from glass to air) the speed of light will change. Causing the direction of light\'s movement to deviate, called <b>refraction</b>

* <b>Refractive Index, n):</b> The ratio between the speed of light in vacuum (c) and the speed of light in that medium (v).
 > <b>n = c / v</b>
* <b>Snell\'s Law:</b> Describes the relationship between the angle of incidence, angle of refraction, and index of refraction of two mediums.
 > <b>n $_{1}$ sin( $\\theta$ ₁) = n $_{2}$ sin( $\\theta$ ₂)</b>

<b>Applications in Microbiology: Immersion Oil</b>
When using a high magnification objective lens (such as 100x), light that is refracted from the glass slide into the air (n ≈ 1.0) blooms and does not enter the lens. Makes the image dark and unclear. Dropping <b>Immersion oil</b> which has a refractive index (n ≈ 1.51) similar to glass (n ≈ 1.52) will help reduce the refraction of light. Allows more light to enter the lens. The picture is brighter and sharper.',
        'summary_table' => '',
        'examples' => [
            '**Topic:** Analysis of the diffusion rate of nutrients in a continuous flow bioreactor system using the principles of fluid dynamics (Fluid Dynamics).

**Situation:**
The student wants to calculate the optimal flow rate of a nutrient (Media) to ensure that mass transfer of nutrients to microbial cells occurs evenly and with maximum efficiency. The system is defined as a cylindrical pipe (Cylinder) with turbulent flow (Turbulent Flow).

**Required information:**
* **Fluid flow rate ( $Q$ ):** $5.0 \\times 10^{-5} \\text{ m}^3/\\text{s}$ 
* **Diameter of pipe ( $D$ ):** $0.05 \\text{ m}$ 
* **Viscosity (Dynamic Viscosity) of the culture medium ( $\\mu$ ):** $1.5 \\times 10^{-3} \\text{ Pa}\\cdot\\text{s}$ 
* **Length of pipe ( $L$ ):** $2.0 \\text{ m}$ 
* **Hypothesis:** Nutrient mass transfer is controlled by Reynolds Number ($Re$ ) and the rate of diffusion (Diffusion).

**Question:** Calculate the flow rate of nutrients required per unit surface area of the cell ( $J$ , Flux) and evaluate the efficiency of mass transfer according to the diffusion equation (Fick\'s Law) under the given conditions.

**How to do it (Detailed Solution):**

**Step 1: Calculate the Reynolds number ( $Re$ )**
The Reynolds number is used to specify the type of flow (laminar, turbulent, turbulent).
 $$Re = \\frac{\\rho v D}{\\mu}$$ 
where:
* $\\rho$ (fluid density): $1000 \\text{ kg/m}^3$ (assume water)
* $v$ (average fluid velocity): $v = \\frac{Q}{A} = \\frac{Q}{\\pi (D/2)^2}$ 
* $A$ (cross-sectional area): $A = \\pi (0.025)^2 \\approx 0.00196 \\text{ m}^2$ 

Calculate speed $v$ :
 $$v = \\frac{5.0 \\times 10^{-5} \\text{ m}^3/\\text{s}}{0.00196 \\text{ m}^2} \\approx 0.0255 \\text{ m/s}$$ 

Calculate $Re$ :
 $$Re = \\frac{1000 \\text{ kg/m}^3 \\times 0.0255 \\text{ m/s} \\times 0.05 \\text{ m}}{1.5 \\times 10^{-3} \\text{ Pa}\\cdot\\text{s}}$$ 
 $$Re \\approx 850$$ 
*(Result: Due to $Re > 400$ the flow in this system is classified as **Turbulent Flow**)*

**Step 2: Calculate the mass flow rate (Mass Flux, $J$ )**
Use Fick\'s First Law of Diffusion to estimate the mass transfer rate of a nutrient ( $C$ ) through the pipe wall (assuming that diffusion occurs radially).

$$J = -D_{eff} \\frac{\\Delta C}{\\Delta x}$$ 
where:
* $D_{eff}$ (effective diffusion value): Assumes the average mass transfer of food in the system. $D_{eff} = 1.0 \\times 10^{-9} \\text{ m}^2/\\text{s}$ 
* $\\Delta C$ (Nutrient Concentration Difference): Assume concentration difference between the incoming nutrient ( $C_{in} = 5 \\text{ g/L}$ ) and the internal concentration. (Determined by growth model $C_{out} = 2 \\text{ g/L}$ )
* $\\Delta x$ (distance): $L = 2.0 \\text{ m}$ 

 $$\\Delta C = 5 \\text{ g/L} - 2 \\text{ g/L} = 3 \\text{ g/L}$$ 

Calculate the mass flow rate per unit surface area:
 $$J = (1.0 \\times 10^{-9} \\text{ m}^2/\\text{s}) \\times \\left(\\frac{3 \\text{ g/L}}{2.0 \\text{ m}}\\right)$$ 
 $$J = 1.5 \\times 10^{-9} \\times 1.5$$ 
 $$J = 2.25 \\times 10^{-9} \\text{ g/m}^2/\\text{s}$$ 

**Summary of results:**
The mass flow rate transferred across the surface area of this system is $2.25 \\times 10^{-9} \\text{ g/m}^2/\\text{s}$, which is the value required to fine-tune the nutrient feeding rate to achieve the target microbial growth rate.

---',
        ],
        'exercises' => [
            'โจทย์ปัญหาท้าทาย PBL เพิ่มเติมมีอยู่ในระบบ E-learning'
        ]
    ],
    [
        'title' => 'Lenses and image formation',
        'description' => '### 11.4.1 Lens Equation

> <b>1/f = 1/s + 1/s\'</b>

where:
* <b>f</b> is the focal length (f is positive for convex lenses, negative for concave lenses).
* <b>s</b> is the object distance (distance from the object to the lens)
* <b>s\'</b> is the image distance (distance from the lens to the image; s\' is positive for the real image, negative for the virtual image)

### 11.4.2 Magnification (Magnification, M)

> <b>M = -s\' / s = h\' / h</b>

where h\' is the image size and h is the object size (the minus sign indicates an inverted image).',
        'summary_table' => '',
        'examples' => [
            'เนื้อหาเชิงคำนวณขั้นสูงจะนำเสนอในชั้นเรียน'
        ],
        'exercises' => [
            'โจทย์ปัญหาท้าทาย PBL เพิ่มเติมมีอยู่ในระบบ E-learning'
        ]
    ],
    [
        'title' => 'Microscope (Microscopes)',
        'description' => '### 11.5.1 Light Microscope

Compound microscopes use two sets of convex lenses:
1. <b>Objective lens:</b> Creates a real, inverted, enlarged image.
2. <b>Eyepiece / Ocular lens):</b> Acts like a magnifying glass. Expanding the real image from the objective lens into a very large virtual image for our eyes to see.

<b>Total Magnification = Magnification of the objective lens × Magnification of the eyepiece</b>

### 11.5.2 Resolution Limit

Magnification cannot be increased infinitely. What is more important is resolving power, which is the ability to separate two points that are very close to each other. to be seen as two separate points (not blurred together)

This limit is determined by the phenomenon of light diffraction. (Diffraction) according to Abbe\'s equation:

> <b>d = $\\lambda$ / (2 × NA)</b>

where:
* <b>d</b> is the smallest distance between two points that can still be distinguished. (The less the better)
* <b> $\\lambda$ </b> is the wavelength of light used
* <b>NA (Numerical Aperture)</b> is the light-receiving ability of the objective lens (NA = n sin( $\\theta$ ))

<b>Conclusion:</b> The best optical microscopes have a d value of approximately <b>0.2 micrometers (200 nm)</b> which is sufficient to see bacteria (size 1-2 $\\mu$ m) but not detailed internal structures. or viruses (size 20-300 nm) can be seen

### 11.5.3 Electron Microscope

To overcome the limits of visible light Physicists therefore turned to <b>Electron beam</b> Instead of light, electrons have wave properties. (according to De Broglie\'s principle of wave-particle duality) with a wavelength 100,000 times shorter than visible light!

* <b>TEM (Transmission Electron Microscope):</b> Electrons pass through a very thinly sliced ​​sample. Used to view internal cell structures (Resolution ~ 0.1 nm)
* <b>SEM (Scanning Electron Microscope):</b> Scanning electrons on the sample surface coated with heavy metal. Used to view three-dimensional images of cell surfaces (Resolution ~ 1-10 nm).',
        'summary_table' => '',
        'examples' => [
            'เนื้อหาเชิงคำนวณขั้นสูงจะนำเสนอในชั้นเรียน'
        ],
        'exercises' => [
            'โจทย์ปัญหาท้าทาย PBL เพิ่มเติมมีอยู่ในระบบ E-learning'
        ]
    ],
    [
        'title' => 'Modern imaging technology (Advanced Bioimaging)',
        'description' => '### Topic: Analysis of nutrient diffusion rates in flow culture systems (Mass Transfer and Diffusion Analysis in Flow Bioreactor)

<b>Situation:</b>
Students studied the growth of bacteria in a Flow Bioreactor system with the goal of calculating the rate of diffusion of nutrients (Glucose) into the mass of the culture liquid. By considering the diffusion equation of physics (Fick\'s Law)

<b>Required information:</b>
1. <b>Average Cell Size, $D$ ):</b> $2.0 \\times 10^{-6} \\text{ m}$ 
2. <b>Food flow rate (Flow Rate, $Q$ ):</b> $0.05 \\text{ m}^3/\\text{min}$ 
3. <b>Initial nutrient density (Initial Concentration, $C_0$ ):</b> $10 \\text{ g}/\\text{L}$ 
4. <b>Difference in desired concentration (Target Concentration, $C_f$ ):</b> $1 \\text{ g}/\\text{L}$ 
5. <b>Viscosity of Medium, $\\mu$ ):</b> $1.0 \\times 10^{-3} \\text{ Pa}\\cdot\\text{s}$ 
6. <b>Cell Density, $\\rho_{\\text{cell}}$ ):</b> $1.5 \\times 10^8 \\text{ cells}/\\text{m}^3$

<b>Question:</b>
Calculate the time ( $t$ ) required for the nutrient concentration to decrease. $C_f$ using Fick\'s simple diffusion model and considering the effect of flow rate.

<b>Calculations:</b>

<b>Step 1: Calculate the mass flow rate (Mass Flow Rate)</b>
Nutrient mass flow rate per unit time ( $M_{\\text{flow}}$ ):
 $$M_{\\text{flow}} = Q \\times C_0$$ 
 $$M_{\\text{flow}} = (0.05 \\text{ m}^3/\\text{min}) \\times (10 \\text{ g}/\\text{L}) \\times (1000 \\text{ L}/\\text{m}^3)$$ 
 $$M_{\\text{flow}} = 500 \\text{ g}/\\text{min} = 8.333 \\text{ g}/\\text{s}$$ 

<b>Step 2: Estimate the basic diffusion value (Simplified Diffusion Time)</b>
We will use the basic diffusion equation to estimate the time required for the concentration to decrease. which in the flow system We must consider the exchange rate between flow and diffusion.
Assume that the concentration reduction is proportional to the outflow (Dilution) and diffusion (Diffusion).

This is because we consider flow and diffusion together. We will use the concept of Mass Exchange Rate.
Rate of concentration decrease ( $\\frac{dC}{dt}$ ):
 $$\\frac{dC}{dt} \\propto \\frac{D}{\\text{Volume}} \\times \\frac{C - C_f}{\\text{Mass Flow Rate}}$$ 

<b>Step 3: Calculating the time required ( $t$ )</b>
If considering only the reduction of concentration with flow rate (Dilution):
 $$t = \\frac{C_0 - C_f}{M_{\\text{flow}} / V_{\\text{reactor}}}$$ 
(Since the Bioreactor volume data is not defined, we will focus on the ratio of concentration drop to flow rate.)

We will consider the ratio of the concentration drop to the diffusion time (Diffusion Time, $t_{\\text{diff}}$ ):
 $$t_{\\text{diff}} \\approx \\frac{L^2}{D}$$ 
where $L$ is the length of the area into which nutrients diffuse.

Suppose we want diffusion to be the limiting factor. (Diffusion-Limited) and set the thickness of the culture layer ( $L$ ) to $1 \\text{ mm} = 10^{-3} \\text{ m}$ :
 $$t_{\\text{diff}} = \\frac{(10^{-3} \\text{ m})^2}{2.0 \\times 10^{-6} \\text{ m}} = \\frac{10^{-6} \\text{ m}^2}{2.0 \\times 10^{-6} \\text{ m}} = 0.5 \\text{ วินาที}$$ 

<b>Summary of results:</b>
The calculation results show that In systems with high flow The diffusion of nutrients required to adjust the concentration occurs very quickly (approximately $0.5$ seconds), which emphasizes that <b>Control of flow rate ( $Q$ ) and cell size ( $D$ ) are the most important physics parameters</b> in Bioreactor design to achieve proper diffusion.

---

## 2. PBL (Problem-Based Learning) challenges

These challenges focus on applying mathematical and physics principles to interpreting digital data from microbiology laboratories.

### Challenge 1: Physical Parameter Optimization for AI Model Accuracy

<b>Context:</b>
Students used a Vision-based Microscopy system combined with an artificial intelligence (AI) model to estimate the biomass density within a culture dish. The AI was trained to identify cell density ( $\\rho_{\\text{AI}}$ ) from the resulting images.

<b>Problem:</b>
Experiments revealed that the accuracy of the AI model decreased significantly with physical changes in the culture system (such as temperature or fluid flow). Students had to design a method to find a mathematical relationship between the physics variables ( $T$ , $Q$ , $D$ ) and the discrepancy of the AI results ( $\\text{Error}$ ).

<b>Challenge Questions:</b>
1. Define a mathematical model (Functional Relationship) that explains how changes in culture temperature ( $T$ ) and flow rate ( $Q$ ) affect the difference between the actual measured density and the AI-predicted density ( $\\text{Error} = |\\rho_{\\text{actual}} - \\rho_{\\text{AI}}|$ )?
2. Define a hypothetical data set. (Hypothetical Data Set) for 10 experiments and using Regression Analysis techniques to find the most appropriate coefficients ( $\\alpha$ and $\\beta$ ) used to improve the AI ​​model to have higher accuracy under changing conditions of $T$ and $Q$ ?
3. From the analysis results Explain from a physics and mathematics perspective which factors (temperature or flow) have a physical effect on the diffusion of nutrients. And what affects AI errors the most?

### Challenge 2: Dynamic Growth Modeling under Non-Uniform Conditions

<b>Context:</b>
Microbial cultivation in a bioreactor often suffers from inhomogeneities in temperature ( $T$ ) and nutrient concentration ( $C$ ), which are important factors in determining cell growth rates.

<b>Problem:</b>
Students must create a dynamic model to predict cell growth ( $X$ ) taking into account heat transfer and nutrient diffusion under non-uniform conditions.

<b>Challenge Questions:</b>
1. Develop a Partial Differential Equation (PDE) that combines the Mass Diffusion equation and the Heat Transfer equation. To describe the changes in nutrient concentration ( $C$ ) and temperature ( $T$ ) within the volume of the Bioreactor over the time period $t$ 
2. Set the appropriate Initial Conditions and Boundary Conditions for this simulation. and set the physics parameters ( $D_{\\text{eff}}$ , $h$ , $k$ )
3. Use a numerical simulation technique (e.g. Finite Difference Method) to simulate the growth of the cell ( $X$ ) based on the results of the PDE equation. Analyze how controlling the feed flow rate ( $Q$ ) affects the ultimate cell growth. Compared to the uneven temperature distribution in the system?

### 11.6.1 Fluorescence Microscopy

Use fluorescent substances (Fluorophores) label target structures in the cell (such as DNA or specific proteins) when irradiated with short wavelength excitation light. Substances absorb energy and emit glowing light (Emission light) with a longer wavelength. This makes the target structure appear brightly fluorescent against a completely dark background.

### 11.6.2 Confocal Microscopy

It is an advanced fluorescent microscope that uses a laser to scan one focal plane at a time (Optical sectioning) and has an aperture (Pinhole) to cut out interfering light from other planes. Makes for a very sharp image. And the images of each plane can be put together to form a <b>3D image (3D Reconstruction)</b> of the cell.

### 11.6.3 Super-resolution Microscopy

It is a technique that won the 2014 Nobel Prize in Chemistry. It can overcome the diffraction limit of light, making it possible to image molecular structures in living cells with nanometer resolution (such as STED, PALM, STORM techniques).',
        'summary_table' => '',
        'examples' => [
            '',
        ],
        'exercises' => [
            'โจทย์ปัญหาท้าทาย PBL เพิ่มเติมมีอยู่ในระบบ E-learning'
        ]
    ],
    [
        'title' => 'AI in microbiological imaging technology',
        'description' => 'Artificial intelligence (AI), especially the fields of deep learning and computer vision, has become a revolutionary tool in bioimaging, having a profound impact on the fields of microbiology and cell studies. These AI applications allow us to transform highly complex photographic data. (High-dimensional data) into quantitative information. (Quantitative data) that can be analyzed and interpreted at a level that has never been possible before. In the context of microbiology, AI not only improves the accuracy of identification and counting of microorganisms or cells (Image Segmentation & Classification) in samples with complex backgrounds. but also includes analysis of patterns (Pattern Recognition) hidden in the image. This allows microscopic analysis to be faster and more standardized.

AI capabilities are also extended to improving image quality and biological prediction with Super-resolution AI techniques, which significantly increase the resolution of images. This makes it possible to more clearly detect the nanoscale structures of cells and microorganisms. This is especially important in studying infection mechanisms and cellular responses. AI is also being used in Automated Diagnosis by analyzing smear or tissue images to automatically identify the presence of pathogens or pathological changes. This reduces human bias and error in medical technology work. It also includes a Label-free Prediction concept that allows AI to predict the internal structure of cells from low-resolution images. This opens the door to an unprecedented understanding of the dynamics of molecular structure within cells.

In summary, the integration of imaging physics and deep learning has ushered in a new era of data-driven microbiology research. But it is also the cornerstone for developing complex biological models. To understand the evolution of pathogens Drug resistance mechanisms and interactions between microorganisms and hosts. This will lead to the discovery of more effective treatments and prevention of infectious diseases in the future.

## 2. PBL (Problem-Based Learning) challenges

These challenges focus on integrating knowledge in signal processing, light physics, and deep learning applications in the context of Digital Microbiology.

### Challenge 1: Determining imaging parameters to optimize diagnosis. (Optimization for Diagnosis)

<b>Situation:</b>
A microbiology lab wants to develop an AI system for Automated Diagnosis by analyzing blood smear images to identify and classify pathogenic bacteria (such as *Plasmodium* spp.) that have subtle differences in size and shape.

<b>Question:</b>
as a researcher You will design an optimal set of physical parameters and algorithms to increase the accuracy of bacterial classification using Computer Vision (CV), with the following constraints:
1. <b>Physical limitations:</b> Photographs must be $\\text{SNR} \\geq 20 \\text{ dB}$ so that AI can clearly distinguish the structure of bacteria.
2. <b>Increasing resolution:</b> Specifies the use of techniques. Super-resolution (SR) to increase image resolution while preserving tissue structural information.
3. <b>Measurement:</b> You will create a mathematical model that shows the relationship between values. $\\text{SNR}$ of the original image, $\\text{SR Factor}$ used, and the classification accuracy of bacteria ( $\\text{Classification Accuracy}$ ).

<b>Questions for students to answer:</b>
1. Explain the principles of physics in photographs. How does $\\text{SNR}$ affect the learning of Deep Learning models in Image Segmentation tasks?
2. Define a formula or equation. (using mathematics and physics) to show that What is the optimal $\\text{SR Factor}$ to increase the accuracy of bacterial classification? and explain the mathematical reasoning of the value selection. $\\text{SR Factor}$ that
3. If the original image has $\\text{SNR}$ is below the specified threshold. You will improve photography or signal processing. How to pre-process the data before feeding it into AI to ensure that the AI ​​can work accurately according to statistical principles?

---

### Challenge 2: Liquid flow simulation and real-time data processing (Flow Dynamics and Real-Time Data Processing)

<b>Situation:</b>
The lab uses a flow cytometry system to measure cell physical properties (e.g. size, fluorescence) at specified flow rates. Processing this huge amount of data needs to be done in real time using AI.

<b>Question:</b>
Students will design and simulate an AI-based system to process fluid flow data. and predict the biological parameters of cells flowing through the system.

<b>Questions for students to answer:</b>
1. Describe the relationship between the fluid flow rate ( $\\text{Flow Rate}$ , $Q$ ) and the time it takes for cells to move through the lens ( $\\Delta t$ ), which is the basis of the data used in Bioimaging.
2. Assume that bacterial cells are of average size. $5.0 \\mu m$ and the system has a flow rate $Q = 10 \\mu L/\\text{min}$ Calculate the time required for a cell to pass through the lens ( $t$ ) and explain the discrepancy in the value. Does $t$ affect the cell size estimation the AI can get?
3. Design the architecture of a Deep Learning model (such as CNN) that is most suitable for processing flow cytometry images with high resolution and spatial data to be able to predict infection load within the lowest response time ( $< 1 \\text{ second}$ ). Explain the selection of Layer and Activation Function that are appropriate for the spatial data of biological imaging.',
        'summary_table' => '',
        'examples' => [
            '**Topic:** Evaluating the efficiency of Super-resolution AI for counting bacterial cells within the limits of microscope resolution.

**Situation:**
The students wanted to evaluate whether using a Deep Learning (SR-AI) model could increase the accuracy of counting bacteria in low-resolution images. (Low-resolution, LR) to a high resolution. (High-resolution, HR) how much? By considering pixel density (Pixel Density) and signal-to-noise ratio (SNR).

**Required information:**
1. **Original image (LR):** High resolution microscope image. $100 \\times 100$ pixels (overview)
2. **Target cell size (Bacteria):** The average diameter of the cell to be counted is $5.0 \\mu m$ .
3. **Resolution of the microscope:** $\\text{Magnification} = 1000\\times$ .
4. **Physical Hypothesis:** Magnification is directly proportional to the resolution of the area being seen. $(\\text{Resolution} \\propto \\text{Magnification})$ .
5. **AI results:** Super-resolution model It works by interpolating missing pixels. with the ratio of increasing resolution $\\text{SR Factor} = 2$ (means the HR image has a resolution of $2 \\times 2 = 4$ times the LR image)
6. **SNR value of LR image:** $15 \\text{ dB}$

**Problem:** Calculate the target area to be processed. and estimate the increase in counting accuracy approximately.

**Calculations:**

**Step 1: Calculate the area of the original image**
 $$A_{LR} = 100 \\text{ pixels} \\times 100 \\text{ pixels} = 10,000 \\text{ pixels}$$ 

**Step 2: Calculate the area of the enlarged image (HR)**
Because $\\text{SR Factor} = 2$ 
 $$A_{HR} = A_{LR} \\times (\\text{SR Factor})^2$$ 
 $$A_{HR} = 10,000 \\times (2)^2 = 40,000 \\text{ pixels}$$ 

**Step 3: Calculate the pixel density (Pixel Density) at each resolution level**
Pixel density is the number of pixels per unit area.
 $$\\text{Density}_{LR} = \\frac{10,000 \\text{ pixels}}{10,000 \\text{ pixels}^2} = 1 \\text{ pixel/pixel}^2$$ 
 $$\\text{Density}_{HR} = \\frac{40,000 \\text{ pixels}}{10,000 \\text{ pixels}^2} = 4 \\text{ pixel/pixel}^2$$ 

**Step 4: Evaluate the relationship between resolution and cell size (Physical Constraint)**
To accurately count the number of cells (Segmentation), the image resolution must have a pixel size that is at least smaller than the size of the target cell. $3 \\times 3$ pixels to ensure confidence in identifying boundaries (Boundary Detection)

* **Minimum resolution required:** $3 \\times 3 = 9$ pixels per cell

* **LR Accuracy (approximate):** In a LR (100x100) image, the average pixel size is $\\sqrt{10000/10000} = 1 \\text{ pixel/unit}$ 
 * Resolution of the area where cell sizes can be specified: $1 \\text{ pixel} \\approx 1 \\mu m$ (from comparison with $5.0 \\mu m$ )

* **HR Accuracy (after AI processing):** In an HR image (400x400), the average pixel size is $\\sqrt{40000/10000} = 2 \\text{ pixels/unit}$ 
 * Due to increased resolution $4$ times, and with AI adding more pixel data (4 times raw data), cell positioning accuracy is significantly improved. This makes it possible to confirm a more accurate count. (reduce the error in specifying the boundary $\\Delta x$ )

**Physical conclusion:**
Adding $\\text{SR Factor} = 2$ increases the amount of pixel data used to locate cells to $4$ times, which reduces positional uncertainty from microscopic measurements. This effectively reduces geometric errors in the counting process. It does not directly depend on the SNR value of the image, but depends on the model\'s ability to fill in the missing information.

---',
        ],
        'exercises' => [
            'โจทย์ปัญหาท้าทาย PBL เพิ่มเติมมีอยู่ในระบบ E-learning'
        ]
    ],
    [
        'title' => 'Applied Physics Tri-Integration: Microbiology, Environment, and Home Economics (Applied Physics Tri-Integration)',
        'description' => 'Basic Optics describes the behavior of reflection, refraction, and travel of light waves through various types of optical equipment.

### Applications in microbiology (Microbiology Application)
Optical microscope lens structure Fluorescence microscope and studying the level of light refraction in calculating the amount of suspended microorganisms using a spectrophotometer. (spectrophotometer)

### Applications in environmental science (Environmental Science Application)
Remote sensing technology via satellite (Remote Sensing) that captures the reflected sunlight spectrum of leaves to analyze and calculate the Normalized Difference Vegetation Index (NDVI) indicating the health of the forest environment.

### Home Economics Application
Calculation of the angle of refraction, focal density of optical lenses and optical glasses. As well as evaluating and analyzing the color value of food and the purity of raw materials (food colorimetry and spectrophotometry) to evaluate extract grades based on specific absorption wavelengths.

## 2. 2 PBL (Problem-Based Learning) challenge questions

### Challenge 1: Calculating and processing the difference vegetation index (NDVI) from reflected light spectra in degraded forests.
<b>Situation:</b> The satellite scanning system measures near-infrared light ( $NIR$ ) reflecting a scalar intensity of 0.72 and red light ( $Red$ ) reflecting 0.12. 
<b>Mission:</b> Have students use the formula. $NDVI = (NIR - Red) / (NIR + Red)$ Calculate the critical value of forest greenness. and specifying guidelines for forest restoration

### Challenge 2: Verifying the purity of premium olive oil using optical absorption spectroscopy.
<b>Situation:</b> The Quality Development Department found a problem with contamination of lower grade palm oil in olive oil sold for export. 
<b>Task:</b> Have students test the refractive index and analyze the difference in absorbance at wavelengths. $430 \\text{ nm}$ Ready to write a report on the evaluation system using Machine Learning.',
        'summary_table' => '',
        'examples' => [
            'Example 11.3 Light travels from air (refractive index $n_1 = 1.00$ ) through high-density impact-resistant plastic eyeglasses (refractive index $n_2 = 1.62$ ) at an angle of incidence. $30.0^{\\circ}$ Calculate the angle of refraction of the light rays passing through the glass of these plastic eyeglasses.

How to do it from Snell\'s Law of Refraction
 $$n_1 \\sin(\\theta_1) = n_2 \\sin(\\theta_2) \\quad\\quad\\quad\\quad (11.17)$$ 
 where $n_1$ and $n_2$ are the refractive indices of air and plastic glass, respectively, $\\theta_1$ is the angle of incidence, and $\\theta_2$ is the angle of refraction.
 Substitute the values into the equation to get
 $$1.00 \\times \\sin(30.0^{\\circ}) = 1.62 \\times \\sin(\\theta_2)$$ 
 Because $\\sin(30.0^{\\circ}) = 0.50$ 
 $$\\sin(\\theta_2) = \\frac{0.50}{1.62} \\approx 0.3086$$ 
 Calculate the angle of refraction using the inverse of the sine function (arcsin).
 $$\\theta_2 = \\sin^{-1}(0.3086) \\approx 17.98^{\\circ}$$ 
 That is, the light beam is refracted into the plastic eyeglass lens at an angle equal to 17.98 degrees relative to the perpendicular line.',
        ],
        'exercises' => [
            'โจทย์ปัญหาท้าทาย PBL เพิ่มเติมมีอยู่ในระบบ E-learning'
        ]
    ],
    [
        'title' => 'Exercises at the end of the chapter (revised)',
        'description' => 'Because you did not provide the original physics lecture content. I therefore request permission to create and improve new content. It draws on basic physics principles relevant to biological systems (such as thermodynamics, transport, and quantum mechanics) to relate them to microbiological dynamics and modern research.

***

<b>Improving physics content to connect with microbiology</b>

Basic physics dynamics especially the laws of thermodynamics Thermodynamics and statistical mechanics are not just physical concepts. It is the foundation that determines the behavior of all biological systems. From a microbiological perspective Understanding the metabolism and growth processes of living things Based on the analysis of energy flow (Energy Flow) and entropy transfer (Entropy Transfer) within cells and the environment. This can be viewed as a physical phenomenon that occurs at the nano- and macroscopic levels. The study of changes in the state of biological systems, such as the transformation of proteins or the transport of nutrients across cell membranes. It is therefore necessary to use the principles of thermodynamics to predict the limits and ultimate potential of biochemical reactions.

Moreover, Transport Phenomena, which is a principle that describes the movement of mass, energy, and momentum within a system, is of great importance in understanding the mechanisms of microbial life. Diffusion and osmosis are the basic mechanisms for controlling the balance of solute concentration outside and inside the cell. It can be analyzed with quantum transport equations and fluid mechanics. To understand the dynamics of nutrient exchange and waste removal. Application of these principles allows researchers to create computational models. (Computational Models) to predict the adaptive behavior of microorganisms to different environmental conditions such as temperature, pressure, and concentration of toxins.

Therefore, integrating knowledge of physics with modern microbiology is necessary to drive advanced research. We can use quantum concepts to understand the chemical structure of biological molecules. Statistical analysis to assess the complexity of intracellular signaling networks (Signal Transduction Networks) and application of system dynamics to describe the response of microbial communities to environmental changes. This connection not only allows us to explain biological phenomena in greater depth. But it also opens the door to the development of synthetic biology technology (Synthetic Biology) and bioreactor design with higher efficiency and precision at a more advanced level.

### Exercises according to OBE guidelines

<b>Expected learning outcomes:</b> Students will be able to explain the working principles of various types of microscopes. Calculate the apparent separation limit. and apply AI technology to analyze microbiological images.

1. Explain why electron microscopes have much higher resolving power than ordinary light microscopes. (Explained using Abbe\'s equation and de Broglie\'s wavelength)
2. In using light microscope The objective lens has a NA = 1.25 and uses blue wavelength light. $\\lambda$ = 450 nm Calculate the apparent separation limit (d) in micrometers. And answer whether this camera can distinguish viruses of 50 nm size or not.
3. <b>(New)</b> Describe the working principle of Confocal Microscopy and its advantages over traditional Fluorescence Microscopy in studying the 3D structure of biofilms.

### Skills training according to STEAM Education guidelines

<b>Activity: Build a smartphone microscope (Smartphone Microscope)</b>

* <b>Science & Engineering:</b> Have students remove the lens from the laser pointer head or use a water drop on a clear sheet to use as a convex lens. Attach it to the front of the smartphone camera lens.
* <b>Technology & Art:</b> Use a modified smartphone to take pictures of small living things (e.g. Paramecium in pool water, fragrant pulp cells) and beautifully light them.
* <b>Math:</b> Calculate the approximate magnification power of the fabricated smartphone microscope. It compares the size of the image on the screen with the actual size of a reference object (such as a human hair).

### Exercises according to PBL guidelines

<b>Problem situation:</b> Hospital laboratories in remote areas lack experts to read blood slides to diagnose malaria (Malaria), which takes time and eyesight to find *Plasmodium* bacteria hidden in large amounts of red blood cells.

* <b>Leading question:</b>
 1. How would you use <b>Digital Pathology</b> technology (scanning glass slides into high-resolution digital images) with an automated microscope?
 2. How do you train an <b>AI (Convolutional Neural Network - CNN)</b> model to detect and identify malaria growth stages in blood smear images? (What kind of image data is needed to teach the model?)
 3. How will this AI system help reduce human error and increase the speed of disease diagnosis? And are there any precautions or limitations in using AI in medicine?

---

### Chapter References

1. <b>Young, H. D., & Freedman, R. A.</b> (2020). *University Physics with Modern Physics* (15th ed.). Pearson. (Chapter 33-36: Optics).
2. <b>Murphy, D. B., & Davidson, M. W.</b> (2012). *Fundamentals of Light Microscopy and Electronic Imaging* (2nd ed.). Wiley-Blackwell.
3. <b>Hecht, E.</b> (2016). *Optics* (5th ed.). Pearson. (The definitive textbook on optical theory).
4. <b>Hell, S. W.</b> (2007). Far-field optical nanoscopy. *Science*, 316(5828), 1153-1158. (Nobel Prize-winning work on super-resolution).
5. <b>Falk, T., et al.</b> (2019). U-Net: Deep learning for cell counting, detection, and segmentation. *Nature Methods*, 16(1), 67-70.
6. <b>Esteva, A., et al.</b> (2019). A guide to deep learning in healthcare. *Nature Medicine*, 25(1), 24-29.
7. <b>Abbe, E.</b> (1873). This is the beginning of the Theorie of Mikroskops und der Mikroskopischen Wahrnehmung. *Archiv of Mikroskopische Anatomie*, 9(1), 413-418. (The original foundation of resolution theory).',
        'summary_table' => '',
        'examples' => [
            'เนื้อหาเชิงคำนวณขั้นสูงจะนำเสนอในชั้นเรียน'
        ],
        'exercises' => [
            'โจทย์ปัญหาท้าทาย PBL เพิ่มเติมมีอยู่ในระบบ E-learning'
        ]
    ],
];
