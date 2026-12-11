import Toastify from 'toastify-js'
import 'toastify-js/src/toastify.css'

// Toast configuration
const toastConfig = {
  duration: 1000,
  gravity: 'top',
  position: 'center',
  stopOnFocus: true,
  style: {
    background: '#EF9B3B',
    borderRadius: '8px',
    fontSize: '14px',
    fontWeight: '500',
  }
}

// Success toast
export const showSuccess = (message) => {
  Toastify({
    ...toastConfig,
    text: message,
    style: {
      ...toastConfig.style,
      background: '#28a745',
    }
  }).showToast()
}

// Error toast
export const showError = (message) => {
  Toastify({
    ...toastConfig,
    text: message,
    style: {
      ...toastConfig.style,
      background: '#dc3545',
    }
  }).showToast()
}

// Warning toast
export const showWarning = (message) => {
  Toastify({
    ...toastConfig,
    text: message,
    style: {
      ...toastConfig.style,
      background: '#ffc107',
      color: '#000',
    }
  }).showToast()
}

// Info toast
export const showInfo = (message) => {
  Toastify({
    ...toastConfig,
    text: message,
    style: {
      ...toastConfig.style,
      background: '#17a2b8',
    }
  }).showToast()
}

// Default toast (orange theme)
export const showToast = (message) => {
  Toastify({
    ...toastConfig,
    text: message,
  }).showToast()
}
