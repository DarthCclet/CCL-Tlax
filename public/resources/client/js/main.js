; (() => {
  const themeToggle = document.querySelector(".theme-toggle")
  const html = document.documentElement
  const hamburger = document.querySelector(".hamburger")
  const navbarMenu = document.querySelector(".navbar-menu")
  const mobileBackdrop = document.querySelector(".mobile-menu-backdrop")
  const pageLoader = document.getElementById("page-loader")
  const Swal = window.Swal // Declare Swal variable
  const bootstrap = window.bootstrap // Declare bootstrap variable

  function initTheme() {
    const savedTheme = localStorage.getItem("theme") || "light"
    html.setAttribute("data-theme", savedTheme)
    updateThemeIcon(savedTheme)
  }

  function updateThemeIcon(theme) {
    const icon = themeToggle.querySelector("i")
    if (theme === "dark") {
      icon.className = "bi bi-sun"
    } else {
      icon.className = "bi bi-moon-stars"
    }
  }

  function toggleTheme() {
    const currentTheme = html.getAttribute("data-theme")
    const newTheme = currentTheme === "light" ? "dark" : "light"
    html.setAttribute("data-theme", newTheme)
    localStorage.setItem("theme", newTheme)
    updateThemeIcon(newTheme)
  }

  if (themeToggle) {
    themeToggle.addEventListener("click", toggleTheme)
  }

  function toggleMobileMenu() {
    const isActive = navbarMenu.classList.contains("active")
    navbarMenu.classList.toggle("active")
    hamburger.classList.toggle("active")
    mobileBackdrop.classList.toggle("active")
    hamburger.setAttribute("aria-expanded", !isActive)
    document.body.style.overflow = isActive ? "" : "hidden"
  }

  function closeMobileMenu() {
    navbarMenu.classList.remove("active")
    hamburger.classList.remove("active")
    mobileBackdrop.classList.remove("active")
    hamburger.setAttribute("aria-expanded", "false")
    document.body.style.overflow = ""
  }

  if (hamburger) {
    hamburger.addEventListener("click", toggleMobileMenu)
  }

  if (mobileBackdrop) {
    mobileBackdrop.addEventListener("click", closeMobileMenu)
  }

  const navLinks = document.querySelectorAll(".nav-link")
  navLinks.forEach((link) => {
    link.addEventListener("click", (e) => {
      if (link.getAttribute("href").startsWith("#")) {
        e.preventDefault()
        const targetId = link.getAttribute("href").substring(1)
        const targetElement = document.getElementById(targetId)
        if (targetElement) {
          closeMobileMenu()
          const offset = 100
          const elementPosition = targetElement.getBoundingClientRect().top
          const offsetPosition = elementPosition + window.pageYOffset - offset
          window.scrollTo({
            top: offsetPosition,
            behavior: "smooth",
          })
        }
      } else {
        closeMobileMenu()
      }
    })
  })

  function hideLoader() {
    if (pageLoader) {
      pageLoader.classList.add("hidden")
      setTimeout(() => {
        pageLoader.style.display = "none"
      }, 300)
    }
  }

  window.addEventListener("load", hideLoader)

  setTimeout(hideLoader, 3000)

  const observerOptions = {
    threshold: 0.1,
    rootMargin: "0px 0px -50px 0px",
  }

  const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry, index) => {
      if (entry.isIntersecting) {
        setTimeout(() => {
          entry.target.classList.add("revealed")
        }, index * 100)
        revealObserver.unobserve(entry.target)
      }
    })
  }, observerOptions)

  const revealElements = document.querySelectorAll(".reveal-on-scroll")
  revealElements.forEach((el) => revealObserver.observe(el))

  const statNumbers = document.querySelectorAll(".stat-number[data-target]")

  function animateCounter(element) {
    const target = Number.parseInt(element.getAttribute("data-target"))
    const duration = 2000
    const increment = target / (duration / 16)
    let current = 0

    const updateCounter = () => {
      current += increment
      if (current < target) {
        element.textContent = Math.floor(current).toLocaleString()
        requestAnimationFrame(updateCounter)
      } else {
        element.textContent = target.toLocaleString()
      }
    }

    updateCounter()
  }

  const counterObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        animateCounter(entry.target)
        counterObserver.unobserve(entry.target)
      }
    })
  }, observerOptions)

  statNumbers.forEach((stat) => counterObserver.observe(stat))

  const heroParallaxBg = document.querySelector(".hero-parallax-bg")
  const heroParallaxMid = document.querySelector(".hero-parallax-mid")

  if (heroParallaxBg && heroParallaxMid) {
    let ticking = false

    window.addEventListener("scroll", () => {
      if (!ticking) {
        window.requestAnimationFrame(() => {
          const scrolled = window.pageYOffset
          heroParallaxBg.style.transform = `translateY(${scrolled * 0.5}px)`
          heroParallaxMid.style.transform = `translateY(${scrolled * 0.3}px)`
          ticking = false
        })
        ticking = true
      }
    })
  }

  const contactForm = document.getElementById("contact-form")

  function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
    return re.test(email)
  }

  function validatePhone(phone) {
    const re = /^[\d\s\-+$$$$]+$/
    return phone === "" || re.test(phone)
  }

  function showError(input, message) {
    const group = input.closest(".form-floating-group")
    const error = group.querySelector(".form-error")
    group.classList.add("error")
    group.classList.remove("success")
    if (error) {
      error.textContent = message
    }
  }

  function showSuccess(input) {
    const group = input.closest(".form-floating-group")
    group.classList.remove("error")
    group.classList.add("success")
  }

  function clearValidation(input) {
    const group = input.closest(".form-floating-group")
    group.classList.remove("error", "success")
  }

  function validateInput(input) {
    const value = input.value.trim()
    const name = input.name

    if (input.hasAttribute("required") && value === "") {
      showError(input, "Este campo es obligatorio")
      return false
    }

    if (name === "email" && value !== "") {
      if (!validateEmail(value)) {
        showError(input, "Ingrese un correo electrónico válido")
        return false
      }
    }

    if (name === "phone" && value !== "") {
      if (!validatePhone(value)) {
        showError(input, "Ingrese un número de teléfono válido")
        return false
      }
    }

    if (name === "name" && value !== "" && value.length < 2) {
      showError(input, "El nombre debe tener al menos 2 caracteres")
      return false
    }

    if (name === "message" && value !== "" && value.length < 10) {
      showError(input, "El mensaje debe tener al menos 10 caracteres")
      return false
    }

    if (value !== "") {
      showSuccess(input)
    } else {
      clearValidation(input)
    }
    return true
  }

  if (contactForm) {
    const inputs = contactForm.querySelectorAll(".form-input")

    inputs.forEach((input) => {
      input.addEventListener("blur", () => validateInput(input))
      input.addEventListener("input", () => {
        if (input.closest(".form-floating-group").classList.contains("error")) {
          validateInput(input)
        }
      })
    })

    contactForm.addEventListener("submit", async (e) => {
      e.preventDefault()

      let isValid = true
      inputs.forEach((input) => {
        if (!validateInput(input)) {
          isValid = false
        }
      })

      if (isValid) {
        const submitButton = contactForm.querySelector('button[type="submit"]')
        const originalText = submitButton.innerHTML
        submitButton.innerHTML = '<span>Enviando...</span><i class="bi bi-hourglass-split"></i>'
        submitButton.disabled = true

        setTimeout(() => {
          Swal.fire({
            title: "¡Mensaje Enviado!",
            text: "Gracias por contactarnos. Nos pondremos en contacto con usted pronto.",
            icon: "success",
            confirmButtonText: "Aceptar",
          })

          contactForm.reset()
          inputs.forEach((input) => clearValidation(input))
          submitButton.innerHTML = originalText
          submitButton.disabled = false
        }, 1500)
      } else {
        Swal.fire({
          title: "Error de Validación",
          text: "Por favor, corrija los errores en el formulario.",
          icon: "error",
          confirmButtonText: "Aceptar",
        })
      }
    })
  }

  window.togglePassword = () => {
    const passwordInput = document.getElementById("login-password")
    const toggleButton = document.querySelector(".password-toggle i")

    if (passwordInput.type === "password") {
      passwordInput.type = "text"
      toggleButton.className = "bi bi-eye-slash"
    } else {
      passwordInput.type = "password"
      toggleButton.className = "bi bi-eye"
    }
  }

  window.showForgotPasswordModal = () => {
    Swal.fire({
      title: "Recuperar Contraseña",
      html: `
        <p style="text-align: left; margin-bottom: 1.5rem; line-height: 1.8;">
          Ingrese su correo electrónico y le enviaremos instrucciones para restablecer su contraseña.
        </p>
        <input type="email" id="swal-forgot-email" class="custom-swal-input" placeholder="Correo electrónico">
      `,
      showCancelButton: true,
      confirmButtonText: "Enviar",
      cancelButtonText: "Cancelar",
      preConfirm: () => {
        const email = document.getElementById("swal-forgot-email").value
        if (!email) {
          Swal.showValidationMessage("Por favor ingrese su correo electrónico")
          return false
        }
        if (!validateEmail(email)) {
          Swal.showValidationMessage("Por favor ingrese un correo válido")
          return false
        }
        return { email }
      },
    }).then((result) => {
      if (result.isConfirmed) {
        Swal.fire({
          title: "¡Correo Enviado!",
          text: "Revise su bandeja de entrada para instrucciones de recuperación.",
          icon: "success",
          confirmButtonText: "Aceptar",
        })
      }
    })
  }

  window.showRegisterModal = () => {
    Swal.fire({
      title: "Crear Cuenta",
      html: `
        <p style="text-align: left; margin-bottom: 1.5rem; line-height: 1.8;">
          Complete el formulario para crear su cuenta institucional.
        </p>
        <input type="text" id="swal-reg-name" class="custom-swal-input" placeholder="Nombre completo">
        <input type="email" id="swal-reg-email" class="custom-swal-input" placeholder="Correo electrónico">
        <input type="tel" id="swal-reg-phone" class="custom-swal-input" placeholder="Teléfono">
        <input type="password" id="swal-reg-password" class="custom-swal-input" placeholder="Contraseña">
        <input type="password" id="swal-reg-confirm" class="custom-swal-input" placeholder="Confirmar contraseña">
      `,
      showCancelButton: true,
      confirmButtonText: "Registrarse",
      cancelButtonText: "Cancelar",
      width: "600px",
      preConfirm: () => {
        const name = document.getElementById("swal-reg-name").value
        const email = document.getElementById("swal-reg-email").value
        const phone = document.getElementById("swal-reg-phone").value
        const password = document.getElementById("swal-reg-password").value
        const confirm = document.getElementById("swal-reg-confirm").value

        if (!name || !email || !phone || !password || !confirm) {
          Swal.showValidationMessage("Por favor complete todos los campos")
          return false
        }

        if (!validateEmail(email)) {
          Swal.showValidationMessage("Por favor ingrese un correo válido")
          return false
        }

        if (password.length < 8) {
          Swal.showValidationMessage("La contraseña debe tener al menos 8 caracteres")
          return false
        }

        if (password !== confirm) {
          Swal.showValidationMessage("Las contraseñas no coinciden")
          return false
        }

        return { name, email, phone, password }
      },
    }).then((result) => {
      if (result.isConfirmed) {
        Swal.fire({
          title: "¡Cuenta Creada!",
          text: "Su cuenta ha sido creada exitosamente. Puede iniciar sesión ahora.",
          icon: "success",
          confirmButtonText: "Aceptar",
        })
      }
    })
  }

  const loginForm = document.getElementById("login-form")

  if (loginForm) {
    const loginInputs = loginForm.querySelectorAll(".form-input")

    loginInputs.forEach((input) => {
      input.addEventListener("blur", () => validateInput(input))
      input.addEventListener("input", () => {
        if (input.closest(".form-floating-group").classList.contains("error")) {
          validateInput(input)
        }
      })
    })

    loginForm.addEventListener("submit", async (e) => {
      e.preventDefault()

      let isValid = true
      loginInputs.forEach((input) => {
        if (!validateInput(input)) {
          isValid = false
        }
      })

      if (isValid) {
        const submitButton = loginForm.querySelector('button[type="submit"]')
        const originalText = submitButton.innerHTML
        submitButton.innerHTML = '<span>Iniciando sesión...</span><i class="bi bi-hourglass-split"></i>'
        submitButton.disabled = true

        setTimeout(() => {
          Swal.fire({
            title: "¡Bienvenido!",
            text: "Ha iniciado sesión exitosamente.",
            icon: "success",
            confirmButtonText: "Continuar",
          }).then(() => {
            window.location.href = "index.html"
          })

          submitButton.innerHTML = originalText
          submitButton.disabled = false
        }, 1500)
      } else {
        Swal.fire({
          title: "Error de Validación",
          text: "Por favor, corrija los errores en el formulario.",
          icon: "error",
          confirmButtonText: "Aceptar",
        })
      }
    })
  }

  if (Swal) {
    const customSwal = Swal.mixin({
      customClass: {
        popup: "custom-swal-popup",
        title: "custom-swal-title",
        htmlContainer: "custom-swal-html",
        confirmButton: "btn btn-primary",
        cancelButton: "btn btn-secondary",
        input: "custom-swal-input",
        validationMessage: "custom-swal-validation",
      },
      buttonsStyling: false,
      showClass: {
        popup: "swal2-show",
        backdrop: "swal2-backdrop-show",
      },
      hideClass: {
        popup: "swal2-hide",
        backdrop: "swal2-backdrop-hide",
      },
    })

    window.Swal = customSwal

    const style = document.createElement("style")
    style.textContent = `
            .custom-swal-popup {
                background: rgba(255, 255, 255, 0.95) !important;
                backdrop-filter: blur(20px) !important;
                border: 1px solid rgba(255, 255, 255, 0.3) !important;
                border-radius: 16px !important;
                box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2) !important;
            }
            [data-theme="dark"] .custom-swal-popup {
                background: rgba(36, 36, 36, 0.95) !important;
                border-color: rgba(255, 255, 255, 0.1) !important;
            }
            .swal2-show {
                animation: swal-show-animation 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }
            .swal2-hide {
                animation: swal-hide-animation 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }
            .swal2-backdrop-show {
                animation: swal-backdrop-show-animation 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }
            .swal2-backdrop-hide {
                animation: swal-backdrop-hide-animation 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }
            @keyframes swal-show-animation {
                from {
                    opacity: 0;
                    transform: scale(0.8);
                }
                to {
                    opacity: 1;
                    transform: scale(1);
                }
            }
            @keyframes swal-hide-animation {
                from {
                    opacity: 1;
                    transform: scale(1);
                }
                to {
                    opacity: 0;
                    transform: scale(0.8);
                }
            }
            @keyframes swal-backdrop-show-animation {
                from {
                    opacity: 0;
                }
                to {
                    opacity: 1;
                }
            }
            @keyframes swal-backdrop-hide-animation {
                from {
                    opacity: 1;
                }
                to {
                    opacity: 0;
                }
            }
        `
    document.head.appendChild(style)
  }

  window.showContactModal = () => {
    Swal.fire({
      title: "Contáctenos",
      text: "¿Desea ir a la página de contacto?",
      icon: "question",
      showCancelButton: true,
      confirmButtonText: "Sí, ir ahora",
      cancelButtonText: "Cancelar",
    }).then((result) => {
      if (result.isConfirmed) {
       window.location.href = window.routes.contact;
      }
    })
  }

  window.showInfoModal = () => {
    Swal.fire({
      title: "Solicitar Información",
      html: `
                <input type="text" id="swal-name" class="custom-swal-input" placeholder="Nombre completo">
                <input type="email" id="swal-email" class="custom-swal-input" placeholder="Correo electrónico">
                <textarea id="swal-message" class="custom-swal-input" placeholder="¿Qué información necesita?"></textarea>
            `,
      showCancelButton: true,
      confirmButtonText: "Enviar",
      cancelButtonText: "Cancelar",
      preConfirm: () => {
        const name = document.getElementById("swal-name").value
        const email = document.getElementById("swal-email").value
        const message = document.getElementById("swal-message").value

        if (!name || !email || !message) {
          Swal.showValidationMessage("Por favor complete todos los campos")
          return false
        }

        return { name, email, message }
      },
    }).then((result) => {
      if (result.isConfirmed) {
        Swal.fire({
          title: "¡Solicitud Enviada!",
          text: "Nos pondremos en contacto con usted pronto.",
          icon: "success",
          confirmButtonText: "Aceptar",
        })
      }
    })
  }

  window.showServiceDetail = (serviceId) => {
    const services = {
      consulting: {
        title: "Consultoría Estratégica",
        description:
          "Nuestro servicio de consultoría estratégica ayuda a las organizaciones a identificar oportunidades de mejora, optimizar procesos y alcanzar sus objetivos institucionales mediante metodologías probadas y un enfoque personalizado.",
        features: ["Análisis organizacional", "Planificación estratégica", "Gestión del cambio", "Mejora continua"],
      },
      development: {
        title: "Desarrollo Organizacional",
        description:
          "Fortalecemos las capacidades institucionales mediante programas de formación y desarrollo continuo, enfocados en el crecimiento profesional y organizacional.",
        features: ["Capacitación", "Desarrollo de liderazgo", "Gestión del talento", "Cultura organizacional"],
      },
      quality: {
        title: "Gestión de Calidad",
        description:
          "Implementamos sistemas de gestión de calidad certificados para garantizar excelencia operativa y cumplimiento de estándares internacionales.",
        features: ["ISO 9001", "Auditorías", "Mejora de procesos", "Certificaciones"],
      },
      digital: {
        title: "Transformación Digital",
        description:
          "Modernización tecnológica integral para optimizar procesos y mejorar la experiencia del usuario mediante soluciones digitales innovadoras.",
        features: ["Digitalización", "Automatización", "Sistemas integrados", "Innovación tecnológica"],
      },
      talent: {
        title: "Gestión del Talento",
        description:
          "Estrategias innovadoras para atraer, desarrollar y retener el mejor talento humano, creando equipos de alto rendimiento.",
        features: ["Reclutamiento", "Evaluación de desempeño", "Planes de carrera", "Retención de talento"],
      },
      analytics: {
        title: "Análisis de Datos",
        description:
          "Inteligencia de negocios y análisis predictivo para toma de decisiones basada en datos, transformando información en insights accionables.",
        features: ["Business Intelligence", "Análisis predictivo", "Dashboards", "Reportes personalizados"],
      },
    }

    const service = services[serviceId]
    if (service) {
      const featuresHtml = service.features.map((f) => `<li>${f}</li>`).join("")

      Swal.fire({
        title: service.title,
        html: `
                    <p style="text-align: left; margin-bottom: 1rem;">${service.description}</p>
                    <h4 style="text-align: left; margin-top: 1.5rem; margin-bottom: 0.5rem;">Características:</h4>
                    <ul style="text-align: left; padding-left: 1.5rem;">${featuresHtml}</ul>
                `,
        icon: "info",
        confirmButtonText: "Cerrar",
        width: "600px",
      })
    }
  }

  window.showAppointmentModal = () => {
    Swal.fire({
      title: "Solicitar información",
      html: `
                <input type="text" id="swal-appt-name" class="custom-swal-input" placeholder="Nombre completo" style="width: 100%; padding: 12px 16px; margin-bottom: 16px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 15px; transition: all 0.3s ease; box-sizing: border-box;" onfocus="this.style.borderColor='#4CAF50'; this.style.boxShadow='0 0 0 3px rgba(76, 175, 80, 0.1)'" onblur="this.style.borderColor='#e0e0e0'; this.style.boxShadow='none'">
                
                <input type="email" id="swal-appt-email" class="custom-swal-input" placeholder="Correo electrónico" style="width: 100%; padding: 12px 16px; margin-bottom: 16px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 15px; transition: all 0.3s ease; box-sizing: border-box;" onfocus="this.style.borderColor='#4CAF50'; this.style.boxShadow='0 0 0 3px rgba(76, 175, 80, 0.1)'" onblur="this.style.borderColor='#e0e0e0'; this.style.boxShadow='none'">
                
                <input type="tel" id="swal-appt-phone" class="custom-swal-input" placeholder="Teléfono" style="width: 100%; padding: 12px 16px; margin-bottom: 16px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 15px; transition: all 0.3s ease; box-sizing: border-box;" onfocus="this.style.borderColor='#4CAF50'; this.style.boxShadow='0 0 0 3px rgba(76, 175, 80, 0.1)'" onblur="this.style.borderColor='#e0e0e0'; this.style.boxShadow='none'">
                
                <input type="date" id="swal-appt-date" class="custom-swal-input" style="width: 100%; padding: 12px 16px; margin-bottom: 16px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 15px; transition: all 0.3s ease; box-sizing: border-box; cursor: pointer;" onfocus="this.style.borderColor='#4CAF50'; this.style.boxShadow='0 0 0 3px rgba(76, 175, 80, 0.1)'" onblur="this.style.borderColor='#e0e0e0'; this.style.boxShadow='none'">
                
                <select id="swal-appt-time" class="custom-swal-input" style="width: 100%; padding: 12px 16px; margin-bottom: 8px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 15px; transition: all 0.3s ease; box-sizing: border-box; cursor: pointer; background-color: white;" onfocus="this.style.borderColor='#4CAF50'; this.style.boxShadow='0 0 0 3px rgba(76, 175, 80, 0.1)'" onblur="this.style.borderColor='#e0e0e0'; this.style.boxShadow='none'">
                    <option value="">Seleccione hora</option>
                    <option value="09:00">09:00 AM</option>
                    <option value="10:00">10:00 AM</option>
                    <option value="11:00">11:00 AM</option>
                    <option value="14:00">02:00 PM</option>
                    <option value="15:00">03:00 PM</option>
                    <option value="16:00">04:00 PM</option>
                </select>
            `,
      showCancelButton: true,
      confirmButtonText: "Agendar",
      cancelButtonText: "Cancelar",
      preConfirm: () => {
        const name = document.getElementById("swal-appt-name").value
        const email = document.getElementById("swal-appt-email").value
        const phone = document.getElementById("swal-appt-phone").value
        const date = document.getElementById("swal-appt-date").value
        const time = document.getElementById("swal-appt-time").value

        if (!name || !email || !phone || !date || !time) {
          Swal.showValidationMessage("Por favor complete todos los campos")
          return false
        }

        return { name, email, phone, date, time }
      },
    }).then((result) => {
      if (result.isConfirmed) {
        Swal.fire({
          title: "¡Cita Agendada!",
          text: "Recibirá una confirmación por correo electrónico.",
          icon: "success",
          confirmButtonText: "Aceptar",
        })
      }
    })
  }

  window.scrollToSection = (sectionId) => {
    const section = document.getElementById(sectionId)
    if (section) {
      const offset = 100
      const elementPosition = section.getBoundingClientRect().top
      const offsetPosition = elementPosition + window.pageYOffset - offset
      window.scrollTo({
        top: offsetPosition,
        behavior: "smooth",
      })
    }
  }

  window.showHistoryModal = () => {
    Swal.fire({
      title: "Sobre nosotros",
      html: `
                <p style="text-align: left; line-height: 1.8;">
                  El Centro de Conciliación Laboral del Estado de Tlaxcala es un
                  organismo público descentralizado con autonomía técnica, operativa, presupuestaria
                  y de gestión, creado conforme a la legislación vigente para implementar el nuevo modelo
                  de justicia laboral en la entidad.
                </p>
                <p style="text-align: left; line-height: 1.8; margin-top: 1rem;">
                  Nuestra razón de ser radica en ser la instancia prejudicial obligatoria
                  y principal vía de acceso a la justicia en la resolución de conflictos laborales
                  individuales. Buscamos erradicar los vicios procesales del sistema anterior, sustituyendo
                  el prolongado litigio por un mecanismo de solución ágil, eficaz y expedito.
                </p>
                <p style="text-align: left; line-height: 1.8; margin-top: 1rem;">
                  Al ofrecer un servicio público gratuito y con enfoque restaurativo,
                  facilitamos que la mayoría de los conflictos se resuelvan mediante el diálogo y la concertación,
                  sin necesidad de recurrir a instancias judiciales. Vigilamos que los convenios alcanzados entre
                  trabajadores y patrones no impliquen la renuncia de derechos irrenunciables de la persona trabajadora.
                  ​Nos proyectamos como un referente nacional en la aplicación de la justicia alternativa, contribuyendo
                  activamente a la construcción de una cultura de respeto mutuo y paz laboral en el ámbito de las relaciones
                  de trabajo en Tlaxcala.
                </p>
            `,
      icon: "info",
      confirmButtonText: "Cerrar",
      width: "600px",
    })
  }

  window.showValueDetail = (valueId) => {
    const values = {
      excellence: {
        title: "Excelencia",
        description:
          "Nos comprometemos a entregar resultados superiores en cada proyecto. La excelencia no es solo un objetivo, es nuestra forma de trabajar. Buscamos constantemente superar las expectativas y establecer nuevos estándares de calidad en todo lo que hacemos.",
      },
      integrity: {
        title: "Integridad",
        description:
          "Actuamos con honestidad, transparencia y ética en todas nuestras relaciones. La confianza es la base de nuestras asociaciones, y la construimos mediante acciones consistentes y comunicación abierta.",
      },
      innovation: {
        title: "Innovación",
        description:
          "Buscamos constantemente nuevas formas de mejorar y crear valor. Fomentamos la creatividad, experimentación y el pensamiento disruptivo para encontrar soluciones innovadoras a los desafíos de nuestros clientes.",
      },
      collaboration: {
        title: "Colaboración",
        description:
          "Trabajamos en equipo para alcanzar objetivos comunes. Creemos en el poder de la colaboración y en que los mejores resultados se logran cuando combinamos talentos, perspectivas y experiencias diversas.",
      },
      responsibility: {
        title: "Responsabilidad",
        description:
          "Asumimos nuestros compromisos con seriedad y dedicación. Somos responsables de nuestras acciones, decisiones y del impacto que generamos en nuestros clientes, colaboradores y comunidades.",
      },
      respect: {
        title: "Respeto",
        description:
          "Valoramos la diversidad y tratamos a todos con dignidad. Creamos un ambiente inclusivo donde cada persona es respetada, escuchada y valorada por sus contribuciones únicas.",
      },
      sustainability: {
        title: "Sostenibilidad",
        description:
          "Comprometidos con el desarrollo sostenible y el cuidado ambiental. Integramos prácticas responsables en nuestras operaciones y ayudamos a nuestros clientes a construir un futuro más sostenible.",
      },
      passion: {
        title: "Pasión",
        description:
          "Amamos lo que hacemos y lo reflejamos en cada proyecto. Nuestra pasión nos impulsa a ir más allá, a innovar constantemente y a entregar resultados que realmente marquen la diferencia.",
      },
    }

    const value = values[valueId]
    if (value) {
      Swal.fire({
        title: value.title,
        html: `<p style="text-align: left; line-height: 1.8;">${value.description}</p>`,
        icon: "info",
        confirmButtonText: "Cerrar",
        width: "600px",
      })
    }
  }



  window.showCareersModal = () => {
    Swal.fire({
      title: "¿Cómo hacer una queja o sugerencia?",
      html: `
              <div style="text-align: left;">
                <p style="line-height: 1.8; margin-bottom: 1.5rem;">
                  El proceso para realizar una <strong>queja</strong> o <strong>sugerencia</strong>
                  es sencillo y busca asegurar que todas las opiniones sean atendidas de forma
                  respetuosa, confidencial y oportuna.
                </p>

                <h4 style="margin-bottom: 1rem;">Pasos a seguir:</h4>
                <ol style="padding-left: 1.5rem; line-height: 2;">
                  <li><strong>Identifica el motivo</strong> de tu queja o sugerencia, describiendo con claridad la situación o mejora que propones.</li>
                  <li><strong>Reúne la información necesaria</strong>, como fechas, nombres, áreas involucradas o cualquier detalle que facilite la atención del caso.</li>
                  <li><strong>Redacta tu queja o sugerencia</strong> de manera respetuosa y objetiva, procurando que sea clara y específica.</li>
                  <li><strong>Envía tu escrito</strong> a través del canal o medio oficial designado por la institución (formulario, buzón, plataforma o ventanilla).</li>
                  <li><strong>Conserva tu folio o comprobante</strong> de registro, si se proporciona, para dar seguimiento a la respuesta o resolución.</li>
                </ol>

                <p style="margin-top: 1.5rem; line-height: 1.8;">
                  Todas las quejas y sugerencias son analizadas por el área correspondiente,
                  garantizando la <strong>confidencialidad</strong> y el <strong>trato imparcial</strong>
                  durante el proceso de atención.
                </p>
              </div>
            `,
      icon: "info",
      confirmButtonText: "Cerrar",
      width: "650px",
    })
  }

  window.showServiceInquiry = (serviceName) => {
    Swal.fire({
      title: `Información sobre ${serviceName}`,
      html: `
                <input type="text" id="swal-inquiry-name" class="custom-swal-input" placeholder="Nombre completo">
                <input type="email" id="swal-inquiry-email" class="custom-swal-input" placeholder="Correo electrónico">
                <input type="tel" id="swal-inquiry-phone" class="custom-swal-input" placeholder="Teléfono">
                <textarea id="swal-inquiry-message" class="custom-swal-input" placeholder="¿Qué le gustaría saber sobre este servicio?" rows="4"></textarea>
            `,
      showCancelButton: true,
      confirmButtonText: "Enviar Consulta",
      cancelButtonText: "Cancelar",
      preConfirm: () => {
        const name = document.getElementById("swal-inquiry-name").value
        const email = document.getElementById("swal-inquiry-email").value
        const phone = document.getElementById("swal-inquiry-phone").value
        const message = document.getElementById("swal-inquiry-message").value

        if (!name || !email || !phone || !message) {
          Swal.showValidationMessage("Por favor complete todos los campos")
          return false
        }

        return { name, email, phone, message, service: serviceName }
      },
    }).then((result) => {
      if (result.isConfirmed) {
        Swal.fire({
          title: "¡Consulta Enviada!",
          text: "Un especialista se pondrá en contacto con usted pronto para discutir sus necesidades.",
          icon: "success",
          confirmButtonText: "Aceptar",
        })
      }
    })
  }

  window.showCustomServiceModal = () => {
    Swal.fire({
      title: "Servicio Personalizado",
      html: `
                <p style="text-align: left; margin-bottom: 1.5rem; line-height: 1.8;">
                    Entendemos que cada organización tiene necesidades únicas.
                    Cuéntenos sobre su proyecto y diseñaremos una solución personalizada.
                </p>
                <input type="text" id="swal-custom-name" class="custom-swal-input" placeholder="Nombre completo">
                <input type="email" id="swal-custom-email" class="custom-swal-input" placeholder="Correo electrónico">
                <input type="text" id="swal-custom-company" class="custom-swal-input" placeholder="Empresa">
                <textarea id="swal-custom-needs" class="custom-swal-input" placeholder="Describa sus necesidades específicas" rows="4"></textarea>
            `,
      showCancelButton: true,
      confirmButtonText: "Enviar Solicitud",
      cancelButtonText: "Cancelar",
      width: "650px",
      preConfirm: () => {
        const name = document.getElementById("swal-custom-name").value
        const email = document.getElementById("swal-custom-email").value
        const company = document.getElementById("swal-custom-company").value
        const needs = document.getElementById("swal-custom-needs").value

        if (!name || !email || !company || !needs) {
          Swal.showValidationMessage("Por favor complete todos los campos")
          return false
        }

        return { name, email, company, needs }
      },
    }).then((result) => {
      if (result.isConfirmed) {
        Swal.fire({
          title: "¡Solicitud Recibida!",
          text: "Nuestro equipo analizará sus necesidades y se pondrá en contacto con una propuesta personalizada.",
          icon: "success",
          confirmButtonText: "Aceptar",
        })
      }
    })
  }

  const filterButtons = document.querySelectorAll(".filter-btn")
  const serviceItems = document.querySelectorAll(".service-item")

  if (filterButtons.length > 0 && serviceItems.length > 0) {
    filterButtons.forEach((btn) => {
      btn.addEventListener("click", () => {
        const filter = btn.getAttribute("data-filter")

        filterButtons.forEach((b) => b.classList.remove("active"))
        btn.classList.add("active")

        serviceItems.forEach((item) => {
          const category = item.getAttribute("data-category")

          if (filter === "all" || category === filter) {
            item.classList.remove("hidden")
            setTimeout(() => {
              item.style.opacity = "1"
              item.style.transform = "scale(1)"
            }, 10)
          } else {
            item.style.opacity = "0"
            item.style.transform = "scale(0.9)"
            setTimeout(() => {
              item.classList.add("hidden")
            }, 300)
          }
        })
      })
    })
  }

  const images = document.querySelectorAll('img[loading="lazy"]')
  const imageObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        const img = entry.target
        img.style.opacity = "0"
        img.style.transition = "opacity 0.6s ease"
        img.addEventListener("load", () => {
          img.style.opacity = "1"
        })
        imageObserver.unobserve(img)
      }
    })
  })

  images.forEach((img) => imageObserver.observe(img))

  const guideNavLinks = document.querySelectorAll(".guide-nav-link")
  guideNavLinks.forEach((link) => {
    link.addEventListener("click", (e) => {
      e.preventDefault()
      const targetId = link.getAttribute("href").substring(1)
      const targetElement = document.getElementById(targetId)
      if (targetElement) {
        const offset = 100
        const elementPosition = targetElement.getBoundingClientRect().top
        const offsetPosition = elementPosition + window.pageYOffset - offset
        window.scrollTo({
          top: offsetPosition,
          behavior: "smooth",
        })
      }
    })
  })

  const carouselElement = document.getElementById("culturalCarousel")
  if (carouselElement && bootstrap) {
    const carousel = new bootstrap.Carousel(carouselElement, {
      interval: 5000,
      ride: "carousel",
      pause: "hover",
      wrap: true,
    })

    carouselElement.addEventListener("slide.bs.carousel", (e) => {
      const activeItem = e.relatedTarget
      activeItem.style.animation = "fadeInScale 0.8s ease-out"
    })
  }

  const legalFilterButtons = document.querySelectorAll(".legal-filter .filter-btn")
  const legalSections = document.querySelectorAll(".legal-section")

  if (legalFilterButtons.length > 0 && legalSections.length > 0) {
    legalFilterButtons.forEach((btn) => {
      btn.addEventListener("click", () => {
        const filter = btn.getAttribute("data-filter")

        legalFilterButtons.forEach((b) => b.classList.remove("active"))
        btn.classList.add("active")

        legalSections.forEach((section) => {
          const category = section.getAttribute("data-category")
          if (category === filter) {
            section.classList.add("active")
          } else {
            section.classList.remove("active")
          }
        })
      })
    })
  }

  window.toggleDocumentGroup = (groupId) => {
    const content = document.getElementById(groupId)
    const header = content.previousElementSibling

    if (content.classList.contains("active")) {
      content.classList.remove("active")
      header.classList.remove("active")
    } else {
      content.classList.add("active")
      header.classList.add("active")
    }
  }

  window.downloadDocument = (event, documentName) => {
    event.preventDefault()
    Swal.fire({
      title: "Descargando Documento",
      html: `<p>Preparando descarga de:<br><strong>${documentName}</strong></p>`,
      icon: "info",
      timer: 2000,
      timerProgressBar: true,
      showConfirmButton: false,
    }).then(() => {
      Swal.fire({
        title: "¡Descarga Iniciada!",
        text: `El documento "${documentName}" se está descargando.`,
        icon: "success",
        confirmButtonText: "Aceptar",
      })
    })
  }

  window.viewCommunication = (commId) => {
    const communications = {
      "001-2024": {
        title: "Comunicado Oficial 001/2024",
        date: "15 de Enero de 2024",
        content:
          "Se informa a la comunidad institucional sobre las nuevas políticas de transparencia y acceso a la información pública que entrarán en vigor a partir del 1 de febrero de 2024. Estas políticas buscan fortalecer la rendición de cuentas y facilitar el acceso ciudadano a la información institucional.",
      },
      "boletin-enero": {
        title: "Boletín Informativo Enero 2024",
        date: "10 de Enero de 2024",
        content:
          "Durante el mes de enero se llevaron a cabo diversas actividades institucionales, incluyendo la inauguración del nuevo centro de capacitación, la firma de convenios de colaboración con instituciones internacionales, y el lanzamiento del programa de innovación tecnológica.",
      },
      "convocatoria-2024": {
        title: "Convocatoria Pública 2024",
        date: "05 de Enero de 2024",
        content:
          "Se convoca a profesionales interesados en participar en la contratación de servicios especializados en consultoría estratégica y desarrollo organizacional. Las bases de la convocatoria están disponibles en nuestro portal institucional.",
      },
    }

    const comm = communications[commId]
    if (comm) {
      Swal.fire({
        title: comm.title,
        html: `
          <p style="text-align: right; color: var(--color-text-secondary); margin-bottom: 1.5rem;">
            <strong>${comm.date}</strong>
          </p>
          <p style="text-align: left; line-height: 1.8;">
            ${comm.content}
          </p>
        `,
        confirmButtonText: "Cerrar",
        width: "700px",
      })
    }
  }

  const activitiesFilterButtons = document.querySelectorAll(".activities-filter .filter-btn")
  const activityItems = document.querySelectorAll(".activity-item")

  if (activitiesFilterButtons.length > 0 && activityItems.length > 0) {
    activitiesFilterButtons.forEach((btn) => {
      btn.addEventListener("click", () => {
        const filter = btn.getAttribute("data-filter")

        activitiesFilterButtons.forEach((b) => b.classList.remove("active"))
        btn.classList.add("active")

        activityItems.forEach((item) => {
          const category = item.getAttribute("data-category")

          if (filter === "all" || category === filter) {
            item.classList.remove("hidden")
            setTimeout(() => {
              item.style.opacity = "1"
              item.style.transform = "scale(1)"
            }, 10)
          } else {
            item.style.opacity = "0"
            item.style.transform = "scale(0.9)"
            setTimeout(() => {
              item.classList.add("hidden")
            }, 300)
          }
        })
      })
    })
  }

  window.viewActivity = (activityId) => {
    const activities = {
      "event-annual-2024": {
        title: "Evento Anual de Innovación 2024",
        date: "15 de Enero de 2024",
        location: "Centro de Convenciones",
        attendees: "250+",
        description:
          "Nuestro evento anual reunió a más de 250 líderes de la industria para discutir las últimas tendencias en innovación institucional. El evento incluyó conferencias magistrales, paneles de discusión y sesiones de networking que permitieron el intercambio de ideas y mejores prácticas.",
        highlights: [
          "Conferencias magistrales de expertos internacionales",
          "Paneles de discusión sobre transformación digital",
          "Sesiones de networking y colaboración",
          "Presentación de casos de éxito institucionales",
        ],
      },
      "workshop-leadership": {
        title: "Taller de Liderazgo Efectivo",
        date: "08 de Enero de 2024",
        location: "Sala de Capacitación Principal",
        attendees: "45",
        description:
          "Taller intensivo de dos días enfocado en el desarrollo de habilidades de liderazgo para mandos medios y directivos. Los participantes trabajaron en casos prácticos y desarrollaron planes de acción personalizados.",
        highlights: [
          "Técnicas de liderazgo transformacional",
          "Gestión de equipos de alto rendimiento",
          "Comunicación efectiva y feedback constructivo",
          "Desarrollo de planes de acción personalizados",
        ],
      },
    }

    const activity = activities[activityId]
    if (activity) {
      const highlightsHtml = activity.highlights.map((h) => `<li>${h}</li>`).join("")

      Swal.fire({
        title: activity.title,
        html: `
          <div style="text-align: left;">
            <div style="display: flex; gap: 1rem; margin-bottom: 1.5rem; flex-wrap: wrap;">
              <span style="color: var(--color-text-secondary);">
                <i class="bi bi-calendar"></i> ${activity.date}
              </span>
              <span style="color: var(--color-text-secondary);">
                <i class="bi bi-geo-alt"></i> ${activity.location}
              </span>
              <span style="color: var(--color-text-secondary);">
                <i class="bi bi-people"></i> ${activity.attendees} asistentes
              </span>
            </div>
            <p style="line-height: 1.8; margin-bottom: 1.5rem;">
              ${activity.description}
            </p>
            <h4 style="margin-bottom: 1rem;">Aspectos Destacados:</h4>
            <ul style="padding-left: 1.5rem; line-height: 2;">
              ${highlightsHtml}
            </ul>
          </div>
        `,
        confirmButtonText: "Cerrar",
        width: "700px",
      })
    }
  }

  window.loadMoreActivities = () => {
    Swal.fire({
      title: "Cargando más actividades...",
      text: "Esta funcionalidad estará disponible próximamente.",
      icon: "info",
      confirmButtonText: "Aceptar",
    })
  }

  window.showLoginModal = () => {
    window.location.href = "/Inicio-sesion";
  }

  initTheme()
})()
