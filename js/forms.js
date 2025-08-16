// =============================================================================
// FORMS JAVASCRIPT FILE - FORM HANDLING & VALIDATION
// =============================================================================

class FormHandler {
    constructor() {
        this.forms = [];
        this.init();
    }

    init() {
        this.setupForms();
        this.setupEventListeners();
    }

    setupForms() {
        // Find all forms on the page
        const contactForm = document.querySelector('#contactForm');
        const tourForm = document.querySelector('#tourForm');
        const newsletterForm = document.querySelector('#newsletterForm');
        
        if (contactForm) {
            this.forms.push({
                element: contactForm,
                type: 'contact',
                validation: this.getContactValidationRules()
            });
        }
        
        if (tourForm) {
            this.forms.push({
                element: tourForm,
                type: 'tour',
                validation: this.getTourValidationRules()
            });
        }
        
        if (newsletterForm) {
            this.forms.push({
                element: newsletterForm,
                type: 'newsletter',
                validation: this.getNewsletterValidationRules()
            });
        }
    }

    setupEventListeners() {
        this.forms.forEach(form => {
            const formElement = form.element;
            
            // Form submission
            formElement.addEventListener('submit', (e) => {
                e.preventDefault();
                this.handleFormSubmission(form);
            });
            
            // Real-time validation
            const inputs = formElement.querySelectorAll('input, textarea, select');
            inputs.forEach(input => {
                input.addEventListener('blur', () => {
                    this.validateField(input, form.validation[input.name]);
                });
                
                input.addEventListener('input', () => {
                    this.clearFieldError(input);
                });
            });
        });
    }

    getContactValidationRules() {
        return {
            name: {
                required: true,
                minLength: 2,
                maxLength: 50,
                pattern: /^[a-zA-Z\s]+$/
            },
            email: {
                required: true,
                pattern: /^[^\s@]+@[^\s@]+\.[^\s@]+$/
            },
            phone: {
                required: false,
                pattern: /^[\+]?[1-9][\d]{0,15}$/
            },
            message: {
                required: true,
                minLength: 10,
                maxLength: 1000
            },
            preferredContact: {
                required: true
            },
            tourType: {
                required: false
            },
            moveInDate: {
                required: false,
                futureDate: true
            }
        };
    }

    getTourValidationRules() {
        return {
            name: {
                required: true,
                minLength: 2,
                maxLength: 50
            },
            email: {
                required: true,
                pattern: /^[^\s@]+@[^\s@]+\.[^\s@]+$/
            },
            phone: {
                required: true,
                pattern: /^[\+]?[1-9][\d]{0,15}$/
            },
            preferredDate: {
                required: true,
                futureDate: true
            },
            preferredTime: {
                required: true
            },
            apartmentId: {
                required: false
            }
        };
    }

    getNewsletterValidationRules() {
        return {
            email: {
                required: true,
                pattern: /^[^\s@]+@[^\s@]+\.[^\s@]+$/
            }
        };
    }

    validateField(field, rules) {
        if (!rules) return true;
        
        const value = field.value.trim();
        let isValid = true;
        let errorMessage = '';
        
        // Required validation
        if (rules.required && !value) {
            isValid = false;
            errorMessage = 'This field is required.';
        }
        
        // Min length validation
        if (rules.minLength && value.length < rules.minLength) {
            isValid = false;
            errorMessage = `Minimum length is ${rules.minLength} characters.`;
        }
        
        // Max length validation
        if (rules.maxLength && value.length > rules.maxLength) {
            isValid = false;
            errorMessage = `Maximum length is ${rules.maxLength} characters.`;
        }
        
        // Pattern validation
        if (rules.pattern && value && !rules.pattern.test(value)) {
            isValid = false;
            if (field.name === 'email') {
                errorMessage = 'Please enter a valid email address.';
            } else if (field.name === 'phone') {
                errorMessage = 'Please enter a valid phone number.';
            } else {
                errorMessage = 'Please enter a valid value.';
            }
        }
        
        // Future date validation
        if (rules.futureDate && value) {
            const selectedDate = new Date(value);
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            
            if (selectedDate < today) {
                isValid = false;
                errorMessage = 'Please select a future date.';
            }
        }
        
        // Show/hide error
        if (!isValid) {
            this.showFieldError(field, errorMessage);
        } else {
            this.clearFieldError(field);
        }
        
        return isValid;
    }

    showFieldError(field, message) {
        this.clearFieldError(field);
        
        const errorDiv = document.createElement('div');
        errorDiv.className = 'field-error';
        errorDiv.textContent = message;
        errorDiv.setAttribute('role', 'alert');
        
        field.classList.add('error');
        field.parentNode.appendChild(errorDiv);
    }

    clearFieldError(field) {
        field.classList.remove('error');
        const errorDiv = field.parentNode.querySelector('.field-error');
        if (errorDiv) {
            errorDiv.remove();
        }
    }

    validateForm(form) {
        const inputs = form.element.querySelectorAll('input, textarea, select');
        let isValid = true;
        
        inputs.forEach(input => {
            const rules = form.validation[input.name];
            if (rules && !this.validateField(input, rules)) {
                isValid = false;
            }
        });
        
        return isValid;
    }

    async handleFormSubmission(form) {
        if (!this.validateForm(form)) {
            this.showMessage('Please correct the errors above.', 'error');
            return;
        }
        
        const formData = new FormData(form.element);
        const submitButton = form.element.querySelector('button[type="submit"]');
        const originalText = submitButton.textContent;
        
        // Show loading state
        submitButton.disabled = true;
        submitButton.textContent = 'Sending...';
        
        try {
            const response = await this.submitForm(formData, form.type);
            
            if (response.success) {
                this.showMessage(response.message || 'Form submitted successfully!', 'success');
                form.element.reset();
                this.clearAllErrors(form.element);
            } else {
                this.showMessage(response.message || 'Form submission failed. Please try again.', 'error');
            }
        } catch (error) {
            console.error('Form submission error:', error);
            this.showMessage('An error occurred. Please try again later.', 'error');
        } finally {
            // Reset button state
            submitButton.disabled = false;
            submitButton.textContent = originalText;
        }
    }

    async submitForm(formData, formType) {
        // For now, simulate API call
        // In production, replace with actual endpoint
        return new Promise((resolve) => {
            setTimeout(() => {
                // Simulate successful submission
                resolve({
                    success: true,
                    message: 'Thank you! We\'ll get back to you soon.'
                });
                
                // In production, replace with actual API call:
                /*
                fetch('/api/contact', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => resolve(data))
                .catch(error => reject(error));
                */
            }, 1000);
        });
    }

    clearAllErrors(formElement) {
        const inputs = formElement.querySelectorAll('input, textarea, select');
        inputs.forEach(input => {
            this.clearFieldError(input);
        });
    }

    showMessage(message, type = 'info') {
        // Remove existing messages
        const existingMessage = document.querySelector('.form-message');
        if (existingMessage) {
            existingMessage.remove();
        }
        
        // Create message element
        const messageDiv = document.createElement('div');
        messageDiv.className = `form-message form-message-${type}`;
        messageDiv.textContent = message;
        messageDiv.setAttribute('role', 'alert');
        
        // Insert at top of first form
        const firstForm = document.querySelector('form');
        if (firstForm) {
            firstForm.parentNode.insertBefore(messageDiv, firstForm);
            
            // Auto-remove after 5 seconds
            setTimeout(() => {
                if (messageDiv.parentNode) {
                    messageDiv.remove();
                }
            }, 5000);
        }
    }

    // Utility method to format phone numbers
    formatPhoneNumber(input) {
        let value = input.value.replace(/\D/g, '');
        
        if (value.length >= 6) {
            value = value.replace(/(\d{3})(\d{3})(\d{4})/, '($1) $2-$3');
        } else if (value.length >= 3) {
            value = value.replace(/(\d{3})(\d{0,3})/, '($1) $2');
        }
        
        input.value = value;
    }

    // Utility method to validate email format
    isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    // Public method to add custom validation rules
    addValidationRules(formType, fieldName, rules) {
        const form = this.forms.find(f => f.type === formType);
        if (form) {
            form.validation[fieldName] = { ...form.validation[fieldName], ...rules };
        }
    }

    // Public method to refresh forms
    refresh() {
        this.forms = [];
        this.setupForms();
        this.setupEventListeners();
    }
}

// Initialize form handler when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    window.formHandler = new FormHandler();
    
    // Add phone number formatting
    const phoneInputs = document.querySelectorAll('input[name="phone"]');
    phoneInputs.forEach(input => {
        input.addEventListener('input', function() {
            window.formHandler.formatPhoneNumber(this);
        });
    });
});

// Export for module systems
if (typeof module !== 'undefined' && module.exports) {
    module.exports = FormHandler;
}
