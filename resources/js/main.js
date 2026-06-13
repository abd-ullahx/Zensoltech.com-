import AOS from 'aos'
import Typed from 'typed.js'
import 'aos/dist/aos.css'

const toggleItem = (item) => {
    if (!item) return
    const dropdownContainer = item.querySelector('.dropdown__container')
    if (!dropdownContainer) return

    if (item.classList.contains('show-dropdown')) {
        dropdownContainer.removeAttribute('style')
        item.classList.remove('show-dropdown')
    } else {
        dropdownContainer.style.height = dropdownContainer.scrollHeight + 'px'
        item.classList.add('show-dropdown')
    }
}

const initMenuToggle = () => {
    const toggle = document.getElementById('nav-toggle')
    const nav = document.getElementById('nav-menu')
    if (!toggle || !nav) return

    toggle.addEventListener('click', () => {
        const isOpen = nav.classList.toggle('show-menu')
        toggle.classList.toggle('show-icon')

        if (isOpen) {
            document.documentElement.classList.add('menu-open')
            document.body.classList.add('menu-open')
        } else {
            document.documentElement.classList.remove('menu-open')
            document.body.classList.remove('menu-open')
        }
    })
}

const initDropdownMenu = () => {
    const dropdownItems = document.querySelectorAll('.dropdown__item')
    if (!dropdownItems.length) return

    dropdownItems.forEach((item) => {
        const dropdownButton = item.querySelector('.dropdown__button')
        if (!dropdownButton) return

        dropdownButton.addEventListener('click', () => {
            const showDropdown = document.querySelector('.show-dropdown')
            toggleItem(item)
            if (showDropdown && showDropdown !== item) {
                toggleItem(showDropdown)
            }
        })
    })
}

const initProcessSteps = () => {
    const steps = document.querySelectorAll('.process-step')
    if (!steps.length) return

    const revealStep = (step) => {
        step.classList.add('show')
    }

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(
            (entries, obs) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        revealStep(entry.target)
                        obs.unobserve(entry.target)
                    }
                })
            },
            { threshold: 0.15 }
        )
        steps.forEach((step) => observer.observe(step))
    } else {
        const onScroll = () => {
            const triggerBottom = window.innerHeight * 0.85
            steps.forEach((step) => {
                const boxTop = step.getBoundingClientRect().top
                if (boxTop < triggerBottom) revealStep(step)
            })
            if ([...steps].every((step) => step.classList.contains('show'))) {
                window.removeEventListener('scroll', onScroll)
            }
        }

        onScroll()
        window.addEventListener('scroll', onScroll)
    }
}

const initFaqToggles = () => {
    const faqItems = document.querySelectorAll('.faq-item')
    faqItems.forEach((item) => {
        const btn = item.querySelector('.faq-question')
        if (!btn) return

        btn.addEventListener('click', () => {
            item.classList.toggle('active')
        })
    })
}

const initHeaderScroll = () => {
    const header = document.querySelector('.header')
    if (!header) return

    header.classList.remove('hide')
    header.classList.add('show')
}

const initHeroVideoScroll = () => {
    const heroSection = document.querySelector('.hero-section')
    const heroVideo = document.querySelector('.hero-video')
    if (!heroSection || !heroVideo) return

    const heroHeight = heroSection.offsetHeight
    let ticking = false

    const updateVideoTransform = () => {
        const scrollY = window.pageYOffset
        const heroTop = heroSection.offsetTop
        const progress = Math.min(Math.max((scrollY - heroTop) / heroHeight, 0), 1)
        const scale = 1 - progress * 0.12
        const translateY = progress * -40
        heroVideo.style.transform = `translate3d(0, ${translateY}px, 0) scale(${scale})`
        ticking = false
    }

    const onScroll = () => {
        if (!ticking) {
            ticking = true
            requestAnimationFrame(updateVideoTransform)
        }
    }

    window.addEventListener('scroll', onScroll, { passive: true })
    updateVideoTransform()
}

const initDynamicYear = () => {
    const yearEl = document.getElementById('currentYear')
    if (yearEl) {
        yearEl.textContent = new Date().getFullYear()
    }
}

const initServiceTabs = () => {
    const serviceTabs = document.querySelectorAll('.service-tab')
    const serviceContents = document.querySelectorAll('.service-content')
    if (!serviceTabs.length || !serviceContents.length) return

    serviceTabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            serviceTabs.forEach((t) => t.classList.remove('active'))
            serviceContents.forEach((c) => c.classList.remove('active'))

            tab.classList.add('active')
            const target = document.getElementById(tab.dataset.service)
            if (target) target.classList.add('active')
        })
    })
}

const initReviewCarousel = () => {
    const container = document.querySelector('.reviews-container')
    const prevBtn = document.getElementById('reviewPrev')
    const nextBtn = document.getElementById('reviewNext')

    if (!container || !prevBtn || !nextBtn) return

    const getScrollDistance = () => {
        const card = container.querySelector('.review-card')
        if (!card) return 0
        return card.offsetWidth + 32
    }

    nextBtn.addEventListener('click', () => {
        container.scrollBy({ left: getScrollDistance(), behavior: 'smooth' })
    })

    prevBtn.addEventListener('click', () => {
        container.scrollBy({ left: -getScrollDistance(), behavior: 'smooth' })
    })
}

const initStatsCounter = () => {
    const counters = document.querySelectorAll('.stat-box span')
    const statsSection = document.querySelector('#stats-section')
    if (!counters.length || !statsSection) return

    let counted = false
    const startCounting = () => {
        counters.forEach((counter) => {
            const target = +counter.getAttribute('data-target')
            let count = 0
            const update = () => {
                const increment = target / 100
                if (count < target) {
                    count += increment
                    counter.innerText = Math.floor(count) + '+'
                    requestAnimationFrame(update)
                } else {
                    counter.innerText = target + '+'
                }
            }
            update()
        })
    }

    const observer = new IntersectionObserver(
        (entries, obs) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting && !counted) {
                    counted = true
                    startCounting()
                    obs.disconnect()
                }
            })
        },
        { threshold: 0.25 }
    )

    observer.observe(statsSection)
}

const initResizeDropdownCleanup = () => {
    const mediaQuery = matchMedia('(min-width: 1118px)')
    const dropdownContainers = document.querySelectorAll('.dropdown__container')
    const dropdownItems = document.querySelectorAll('.dropdown__item')

    const removeStyle = () => {
        if (!mediaQuery.matches) return
        dropdownContainers.forEach((el) => el.removeAttribute('style'))
        dropdownItems.forEach((item) => item.classList.remove('show-dropdown'))

        const toggle = document.getElementById('nav-toggle')
        const nav = document.getElementById('nav-menu')
        if (nav) nav.classList.remove('show-menu')
        if (toggle) toggle.classList.remove('show-icon')
        document.documentElement.classList.remove('menu-open')
        document.body.classList.remove('menu-open')
    }

    window.addEventListener('resize', removeStyle)
}

const initAboutPage = () => {
    const ceoImg = document.querySelector('.ceo-img')
    if (ceoImg) {
        let floatDirection = 1
        let floatAmount = 0

        const floatAnimation = () => {
            floatAmount += 0.2 * floatDirection
            if (floatAmount > 10 || floatAmount < -10) floatDirection *= -1
            ceoImg.style.transform = `translateY(${floatAmount}px) rotateY(2deg)`
            requestAnimationFrame(floatAnimation)
        }

        floatAnimation()
    }

    const tabs = document.querySelectorAll('.tab-link')
    const contents = document.querySelectorAll('.tab-content')
    const bgText = document.querySelector('.bg-text')

    if (tabs.length && contents.length) {
        tabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                tabs.forEach((t) => t.classList.remove('active'))
                contents.forEach((c) => c.classList.remove('active'))

                tab.classList.add('active')
                const target = tab.getAttribute('data-tab')
                const section = document.getElementById(target)
                if (section) section.classList.add('active')
                if (bgText) bgText.textContent = target.toUpperCase()
            })
        })
    }
}

const initPageScripts = () => {
    initMenuToggle()
    initDropdownMenu()
    initProcessSteps()
    initFaqToggles()
    initHeaderScroll()
    initHeroVideoScroll()
    initServiceTabs()
    initReviewCarousel()
    initStatsCounter()
    initDynamicYear()
    initAboutPage()

    AOS.init({ once: true, duration: 1200, easing: 'ease-out-cubic' })

    const typedTarget = document.querySelector('#element')
    if (typedTarget) {
        new Typed('#element', {
            strings: [
                'Modern Web Applications',
                'AI Powered Automation',
                'Custom Software Development',
                'Scalable Mobile Apps',
                'Agency in Boise, Idaho'
            ],
            typeSpeed: 50,
            backSpeed: 30,
            backDelay: 1500,
            loop: true
        })
    }

    initResizeDropdownCleanup()
}

document.addEventListener('DOMContentLoaded', initPageScripts)
