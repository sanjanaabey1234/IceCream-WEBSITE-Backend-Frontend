/**
 * Credit Card Input Masking for Ice Cream Shop
 * Provides secure input masking for credit card numbers
 * Shows first 4 and last 4 digits, masks middle 8 digits
 */

class CreditCardMask {
    constructor(inputId, errorId, options = {}) {
        this.input = document.getElementById(inputId);
        this.error = document.getElementById(errorId);
        this.options = {
            maxLength: 16,
            maskChar: 'X',
            showSuccess: true,
            realTimeValidation: true,
            ...options
        };
        
        this.first4 = "";
        this.last4 = "";
        this.isValid = false;
        
        if (this.input) {
            this.init();
        }
    }
    
    init() {
        // Add event listeners
        this.input.addEventListener("input", (e) => this.handleInput(e));
        this.input.addEventListener("paste", (e) => this.handlePaste(e));
        this.input.addEventListener("focus", () => this.handleFocus());
        this.input.addEventListener("blur", () => this.handleBlur());
        
        // Set initial attributes
        this.input.setAttribute("autocomplete", "cc-number");
        this.input.setAttribute("inputmode", "numeric");
        this.input.setAttribute("maxlength", "16");
    }
    
    handleInput(e) {
        let raw = e.target.value.replace(/\D/g, ""); // only digits
        
        // Limit to maximum length
        if (raw.length > this.options.maxLength) {
            raw = raw.slice(0, this.options.maxLength);
        }
        
        // Determine first4 and last4 based on input length
        if (raw.length <= 4) {
            this.first4 = raw;
            this.last4 = "";
        } else if (raw.length > 4 && raw.length <= 12) {
            this.first4 = raw.slice(0, 4);
            this.last4 = "";
        } else if (raw.length > 12) {
            this.first4 = raw.slice(0, 4);
            this.last4 = raw.slice(-4);
        }
        
        // Build display string
        const display = this.buildDisplayString();
        
        // Update input field
        e.target.value = display;
        
        // Position cursor at end
        this.setCursorToEnd();
        
        // Validate and show feedback
        if (this.options.realTimeValidation) {
            this.validateAndShowFeedback(raw.length);
        }
        
        // Trigger custom event for external listeners
        this.triggerCustomEvent('cardInput', {
            rawLength: raw.length,
            isValid: this.isValid,
            first4: this.first4,
            last4: this.last4
        });
    }
    
    handlePaste(e) {
        e.preventDefault();
        const paste = (e.clipboardData || window.clipboardData).getData('text');
        const numericOnly = paste.replace(/\D/g, '');
        
        if (numericOnly) {
            this.input.value = numericOnly;
            this.input.dispatchEvent(new Event('input'));
        }
    }
    
    handleFocus() {
        this.input.classList.add('focused');
    }
    
    handleBlur() {
        this.input.classList.remove('focused');
    }
    
    buildDisplayString() {
        let display = this.first4;
        
        if (this.first4.length === 4) {
            display += this.options.maskChar.repeat(8); // middle masked
        }
        
        if (this.last4.length > 0) {
            display += this.last4;
        }
        
        return display;
    }
    
    setCursorToEnd() {
        setTimeout(() => {
            const length = this.input.value.length;
            this.input.setSelectionRange(length, length);
        }, 0);
    }
    
    validateAndShowFeedback(rawLength) {
        const isComplete = this.first4.length === 4 && this.last4.length === 4;
        this.isValid = isComplete;
        
        if (this.error) {
            if (isComplete) {
                this.error.classList.add("hidden");
                this.showSuccess();
            } else if (rawLength === 0) {
                this.error.classList.add("hidden");
                this.hideSuccess();
            } else {
                this.error.classList.remove("hidden");
                this.hideSuccess();
                this.updateErrorMessage(rawLength);
            }
        }
    }
    
    updateErrorMessage(rawLength) {
        if (this.error) {
            this.error.textContent = `Please enter a complete 16-digit card number (${rawLength}/16)`;
        }
    }
    
    showSuccess() {
        if (this.options.showSuccess) {
            const successElement = document.getElementById(this.error.id.replace('error', 'success'));
            if (successElement) {
                successElement.classList.remove("hidden");
            }
        }
    }
    
    hideSuccess() {
        if (this.options.showSuccess) {
            const successElement = document.getElementById(this.error.id.replace('error', 'success'));
            if (successElement) {
                successElement.classList.add("hidden");
            }
        }
    }
    
    triggerCustomEvent(eventName, detail) {
        const event = new CustomEvent(eventName, { detail });
        this.input.dispatchEvent(event);
    }
    
    // Public methods
    getRawValue() {
        return this.first4 + '********' + this.last4;
    }
    
    getFirst4() {
        return this.first4;
    }
    
    getLast4() {
        return this.last4;
    }
    
    isValidCard() {
        return this.isValid;
    }
    
    clear() {
        this.input.value = '';
        this.first4 = '';
        this.last4 = '';
        this.isValid = false;
        if (this.error) {
            this.error.classList.add("hidden");
        }
        this.hideSuccess();
    }
    
    // Static method for easy initialization
    static init(inputId, errorId, options = {}) {
        return new CreditCardMask(inputId, errorId, options);
    }
}

// Auto-initialize if elements exist
document.addEventListener('DOMContentLoaded', function() {
    // Try to initialize with common IDs
    const commonConfigs = [
        { input: 'card-input', error: 'card-error' },
        { input: 'credit-card', error: 'credit-card-error' },
        { input: 'cardNumber', error: 'cardNumberError' }
    ];
    
    commonConfigs.forEach(config => {
        if (document.getElementById(config.input) && document.getElementById(config.error)) {
            CreditCardMask.init(config.input, config.error);
        }
    });
});

// Export for module systems
if (typeof module !== 'undefined' && module.exports) {
    module.exports = CreditCardMask;
}

// Global assignment for direct script inclusion
window.CreditCardMask = CreditCardMask;

