/**
 * Frontend Validation Classes
 * Отдельные классы для валидации форм на фронтенде
 */

class FormValidator {
  constructor(formElement) {
    this.form = formElement;
    this.errors = {};
    this.rules = {};
  }

  addRule(fieldName, rule, message) {
    if (!this.rules[fieldName]) {
      this.rules[fieldName] = [];
    }
    this.rules[fieldName].push({ rule, message });
    return this;
  }

  validate() {
    this.errors = {};
    const formData = new FormData(this.form);
    
    for (const [fieldName, rules] of Object.entries(this.rules)) {
      const value = formData.get(fieldName) || '';
      
      for (const { rule, message } of rules) {
        if (!rule(value)) {
          if (!this.errors[fieldName]) {
            this.errors[fieldName] = [];
          }
          this.errors[fieldName].push(message);
        }
      }
    }
    
    this.displayErrors();
    return Object.keys(this.errors).length === 0;
  }

  displayErrors() {
    // Удаляем старые ошибки
    this.form.querySelectorAll('.validation-error').forEach(el => el.remove());
    
    // Показываем новые ошибки
    for (const [fieldName, messages] of Object.entries(this.errors)) {
      const field = this.form.querySelector(`[name="${fieldName}"]`);
      if (field) {
        const errorDiv = document.createElement('div');
        errorDiv.className = 'validation-error text-danger small mt-1';
        errorDiv.textContent = messages.join(', ');
        field.parentNode.appendChild(errorDiv);
        field.classList.add('is-invalid');
      }
    }
  }

  clearErrors() {
    this.errors = {};
    this.form.querySelectorAll('.validation-error').forEach(el => el.remove());
    this.form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
  }
}

// Предопределенные правила валидации
const ValidationRules = {
  required: (value) => value.trim() !== '',
  email: (value) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value),
  number: (value) => !isNaN(parseFloat(value)) && isFinite(value),
  min: (min) => (value) => parseFloat(value) >= min,
  max: (max) => (value) => parseFloat(value) <= max,
  minLength: (min) => (value) => value.length >= min,
  maxLength: (max) => (value) => value.length <= max,
  lat: (value) => {
    const num = parseFloat(value);
    return !isNaN(num) && num >= -90 && num <= 90;
  },
  lon: (value) => {
    const num = parseFloat(value);
    return !isNaN(num) && num >= -180 && num <= 180;
  },
  positiveInt: (value) => {
    const num = parseInt(value);
    return !isNaN(num) && num > 0;
  },
};

// Пример использования для формы астрономических событий
function setupAstroFormValidation() {
  const form = document.getElementById('astroForm');
  if (!form) return;

  const validator = new FormValidator(form);
  
  validator
    .addRule('lat', ValidationRules.lat, 'Широта должна быть от -90 до 90')
    .addRule('lon', ValidationRules.lon, 'Долгота должна быть от -180 до 180')
    .addRule('days', (v) => {
      const num = parseInt(v);
      return !isNaN(num) && num >= 1 && num <= 30;
    }, 'Количество дней должно быть от 1 до 30');

  form.addEventListener('submit', (e) => {
    if (!validator.validate()) {
      e.preventDefault();
      return false;
    }
  });
}

// Инициализация при загрузке страницы
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', setupAstroFormValidation);
} else {
  setupAstroFormValidation();
}

