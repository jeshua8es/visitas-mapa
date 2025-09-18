import { createApp, h } from 'vue'

const App = {
  data() {
    return {
      message: 'Hola Mundo'
    }
  },
  render() {
    return h('div', this.message)
  }
}

createApp(App).mount('#app')