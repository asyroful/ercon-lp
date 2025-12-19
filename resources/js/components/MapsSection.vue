<script setup>
const emit = defineEmits(['openRegion'])

const props = defineProps({
  activeRegion: String
})

function handleClick(e, region) {
  const rect = e.currentTarget.getBoundingClientRect()

  emit('openRegion', {
    region,
    x: rect.x + rect.width / 6,
    y: rect.y + rect.height / 3
  })
}
</script>
<template>
  <svg width="1037" height="440" viewBox="0 0 1037 440" fill="none" xmlns="http://www.w3.org/2000/svg">
    <g clip-path="url(#clip0_6907_11106)">
      <g id="maluku" :class="[
        'group cursor-pointer transition-colors hover:fill-secondary',
        activeRegion === 'maluku' ? 'fill-secondary' : 'fill-[#B8B7B7]'
      ]" @mouseenter="handleClick($event, 'maluku')" @click="handleClick($event, 'maluku')">
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M775.253 80.9844C776.656 80.9844 777.794 82.1245 777.794 83.5245C777.794 84.9245 776.656 86.0646 775.253 86.0646C773.849 86.0646 772.711 84.9245 772.711 83.5245C772.711 82.1245 773.849 80.9844 775.253 80.9844Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M768.542 88.3984C769.945 88.3984 771.083 89.5386 771.083 90.9386C771.083 92.3386 769.945 93.4787 768.542 93.4787C767.138 93.4787 766 92.3386 766 90.9386C766 89.5386 767.138 88.3984 768.542 88.3984Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M776.878 88.3984C778.281 88.3984 779.419 89.5386 779.419 90.9386C779.419 92.3386 778.281 93.4787 776.878 93.4787C775.474 93.4787 774.336 92.3386 774.336 90.9386C774.336 89.5386 775.474 88.3984 776.878 88.3984Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M762.659 91.3203C764.062 91.3203 765.201 92.4605 765.201 93.8605C765.201 95.2604 764.062 96.4006 762.659 96.4006C761.256 96.4006 760.117 95.2604 760.117 93.8605C760.117 92.4605 761.256 91.3203 762.659 91.3203Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M771.846 94.3906C773.25 94.3906 774.388 95.5308 774.388 96.9308C774.388 98.3307 773.25 99.4709 771.846 99.4709C770.443 99.4709 769.305 98.3307 769.305 96.9308C769.305 95.5308 770.443 94.3906 771.846 94.3906Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M755.635 98.3672C757.039 98.3672 758.177 99.5073 758.177 100.907C758.177 102.307 757.039 103.447 755.635 103.447C754.232 103.447 753.094 102.307 753.094 100.907C753.094 99.5073 754.232 98.3672 755.635 98.3672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M778.135 107.875C779.539 107.875 780.677 109.015 780.677 110.415C780.677 111.815 779.539 112.955 778.135 112.955C776.732 112.955 775.594 111.815 775.594 110.415C775.594 109.015 776.732 107.875 778.135 107.875Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M753.534 106.219C754.937 106.219 756.076 107.359 756.076 108.759C756.076 110.159 754.937 111.299 753.534 111.299C752.131 111.299 750.992 110.159 750.992 108.759C750.992 107.359 752.131 106.219 753.534 106.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M762.432 106.219C763.836 106.219 764.974 107.359 764.974 108.759C764.974 110.159 763.836 111.299 762.432 111.299C761.029 111.299 759.891 110.159 759.891 108.759C759.891 107.359 761.029 106.219 762.432 106.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M768.409 115.125C769.812 115.125 770.951 116.265 770.951 117.665C770.951 119.065 769.812 120.205 768.409 120.205C767.006 120.205 765.867 119.065 765.867 117.665C765.867 116.265 767.006 115.125 768.409 115.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M778.026 115.125C779.429 115.125 780.568 116.265 780.568 117.665C780.568 119.065 779.429 120.205 778.026 120.205C776.623 120.205 775.484 119.065 775.484 117.665C775.484 116.265 776.623 115.125 778.026 115.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M751.12 115.125C752.523 115.125 753.662 116.265 753.662 117.665C753.662 119.065 752.523 120.205 751.12 120.205C749.717 120.205 748.578 119.065 748.578 117.665C748.578 116.265 749.717 115.125 751.12 115.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M760.01 115.125C761.414 115.125 762.552 116.265 762.552 117.665C762.552 119.065 761.414 120.205 760.01 120.205C758.607 120.205 757.469 119.065 757.469 117.665C757.469 116.265 758.607 115.125 760.01 115.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M764.307 124.039C765.711 124.039 766.849 125.179 766.849 126.579C766.849 127.979 765.711 129.119 764.307 129.119C762.904 129.119 761.766 127.979 761.766 126.579C761.766 125.179 762.904 124.039 764.307 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M772.143 124.039C773.546 124.039 774.685 125.179 774.685 126.579C774.685 127.979 773.546 129.119 772.143 129.119C770.74 129.119 769.602 127.979 769.602 126.579C769.602 125.179 770.74 124.039 772.143 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M766.44 132.945C767.843 132.945 768.982 134.085 768.982 135.485C768.982 136.885 767.843 138.026 766.44 138.026C765.037 138.026 763.898 136.885 763.898 135.485C763.898 134.085 765.037 132.945 766.44 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M775.339 132.945C776.742 132.945 777.88 134.085 777.88 135.485C777.88 136.885 776.742 138.026 775.339 138.026C773.935 138.026 772.797 136.885 772.797 135.485C772.797 134.085 773.935 132.945 775.339 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M757.55 132.945C758.953 132.945 760.091 134.085 760.091 135.485C760.091 136.885 758.953 138.026 757.55 138.026C756.146 138.026 755.008 136.885 755.008 135.485C755.008 134.085 756.146 132.945 757.55 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M780.581 139.93C781.984 139.93 783.122 141.07 783.122 142.47C783.122 143.87 781.984 145.01 780.581 145.01C779.178 145.01 778.039 143.87 778.039 142.47C778.039 141.07 779.178 139.93 780.581 139.93Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M758.682 141.852C760.086 141.852 761.224 142.992 761.224 144.392C761.224 145.792 760.086 146.932 758.682 146.932C757.279 146.932 756.141 145.792 756.141 144.392C756.141 142.992 757.279 141.852 758.682 141.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M758.682 150.766C760.086 150.766 761.224 151.906 761.224 153.306C761.224 154.706 760.086 155.846 758.682 155.846C757.279 155.846 756.141 154.706 756.141 153.306C756.141 151.906 757.279 150.766 758.682 150.766Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M743.612 157.516C745.015 157.516 746.154 158.656 746.154 160.056C746.154 161.456 745.015 162.596 743.612 162.596C742.209 162.596 741.07 161.456 741.07 160.056C741.07 158.656 742.209 157.516 743.612 157.516Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M752.956 161.516C754.359 161.516 755.497 162.656 755.497 164.056C755.497 165.456 754.359 166.596 752.956 166.596C751.552 166.596 750.414 165.456 750.414 164.056C750.414 162.656 751.552 161.516 752.956 161.516Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M760.737 159.602C762.14 159.602 763.279 160.742 763.279 162.142C763.279 163.542 762.14 164.682 760.737 164.682C759.334 164.682 758.195 163.542 758.195 162.142C758.195 160.742 759.334 159.602 760.737 159.602Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M767.581 168.586C768.984 168.586 770.122 169.726 770.122 171.126C770.122 172.526 768.984 173.666 767.581 173.666C766.177 173.666 765.039 172.526 765.039 171.126C765.039 169.726 766.177 168.586 767.581 168.586Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M746.042 167.602C747.445 167.602 748.583 168.742 748.583 170.142C748.583 171.542 747.445 172.682 746.042 172.682C744.638 172.682 743.5 171.542 743.5 170.142C743.5 168.742 744.638 167.602 746.042 167.602Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M759.151 169.938C760.554 169.938 761.693 171.077 761.693 172.477C761.693 173.877 760.554 175.018 759.151 175.018C757.748 175.018 756.609 173.877 756.609 172.477C756.609 171.077 757.748 169.938 759.151 169.938Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M749.792 186.398C751.195 186.398 752.333 187.539 752.333 188.939C752.333 190.339 751.195 191.479 749.792 191.479C748.388 191.479 747.25 190.339 747.25 188.939C747.25 187.539 748.388 186.398 749.792 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M758.682 186.992C760.086 186.992 761.224 188.132 761.224 189.532C761.224 190.932 760.086 192.072 758.682 192.072C757.279 192.072 756.141 190.932 756.141 189.532C756.141 188.132 757.279 186.992 758.682 186.992Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M678.628 195.312C680.031 195.312 681.169 196.454 681.169 197.854C681.169 199.254 680.031 200.394 678.628 200.394C677.224 200.394 676.086 199.254 676.086 197.854C676.086 196.454 677.224 195.312 678.628 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M721.182 196.633C722.586 196.633 723.724 197.773 723.724 199.173C723.724 200.573 722.586 201.713 721.182 201.713C719.779 201.713 718.641 200.573 718.641 199.173C718.641 197.773 719.779 196.633 721.182 196.633Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M765.307 193.055C766.711 193.055 767.849 194.195 767.849 195.595C767.849 196.995 766.711 198.135 765.307 198.135C763.904 198.135 762.766 196.995 762.766 195.595C762.766 194.195 763.904 193.055 765.307 193.055Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M805.776 197.094C807.179 197.094 808.318 198.234 808.318 199.634C808.318 201.034 807.179 202.174 805.776 202.174C804.373 202.174 803.234 201.034 803.234 199.634C803.234 198.234 804.373 197.094 805.776 197.094Z"
          class="fill-[#B8B7B7]" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M687.526 195.312C688.929 195.312 690.068 196.454 690.068 197.854C690.068 199.254 688.929 200.394 687.526 200.394C686.123 200.394 684.984 199.254 684.984 197.854C684.984 196.454 686.123 195.312 687.526 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M817.182 192.953C818.586 192.953 819.724 194.093 819.724 195.493C819.724 196.893 818.586 198.033 817.182 198.033C815.779 198.033 814.641 196.893 814.641 195.493C814.641 194.093 815.779 192.953 817.182 192.953Z"
          class="fill-[#B8B7B7]" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M696.417 195.312C697.82 195.312 698.958 196.454 698.958 197.854C698.958 199.254 697.82 200.394 696.417 200.394C695.013 200.394 693.875 199.254 693.875 197.854C693.875 196.454 695.013 195.312 696.417 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M751.01 192.719C752.414 192.719 753.552 193.859 753.552 195.259C753.552 196.659 752.414 197.799 751.01 197.799C749.607 197.799 748.469 196.659 748.469 195.259C748.469 193.859 749.607 192.719 751.01 192.719Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M815.542 202.227C816.945 202.227 818.083 203.367 818.083 204.767C818.083 206.167 816.945 207.307 815.542 207.307C814.138 207.307 813 206.167 813 204.767C813 203.367 814.138 202.227 815.542 202.227Z"
          class="fill-[#B8B7B7]" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M715.034 204.484C716.437 204.484 717.576 205.625 717.576 207.025C717.576 208.425 716.437 209.565 715.034 209.565C713.631 209.565 712.492 208.425 712.492 207.025C712.492 205.625 713.631 204.484 715.034 204.484Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M716.495 212.695C717.898 212.695 719.036 213.835 719.036 215.235C719.036 216.635 717.898 217.776 716.495 217.776C715.092 217.776 713.953 216.635 713.953 215.235C713.953 213.835 715.092 212.695 716.495 212.695Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
      </g>
      <path fill-rule="evenodd" clip-rule="evenodd"
        d="M771.151 223.828C772.554 223.828 773.693 224.968 773.693 226.368C773.693 227.768 772.554 228.908 771.151 228.908C769.748 228.908 768.609 227.768 768.609 226.368C768.609 224.968 769.748 223.828 771.151 223.828Z"
        class="fill-[#B8B7B7]" />
      <path fill-rule="evenodd" clip-rule="evenodd"
        d="M799.167 222.961C800.57 222.961 801.708 224.101 801.708 225.501C801.708 226.901 800.57 228.041 799.167 228.041C797.763 228.041 796.625 226.901 796.625 225.501C796.625 224.101 797.763 222.961 799.167 222.961Z"
        class="fill-[#B8B7B7]" />
      <path fill-rule="evenodd" clip-rule="evenodd"
        d="M723.104 231.406C724.507 231.406 725.646 232.546 725.646 233.946C725.646 235.346 724.507 236.487 723.104 236.487C721.701 236.487 720.562 235.346 720.562 233.946C720.562 232.546 721.701 231.406 723.104 231.406Z"
        class="fill-[#B8B7B7]" />
      <path fill-rule="evenodd" clip-rule="evenodd"
        d="M767.581 230.945C768.984 230.945 770.122 232.085 770.122 233.485C770.122 234.885 768.984 236.026 767.581 236.026C766.177 236.026 765.039 234.885 765.039 233.485C765.039 232.085 766.177 230.945 767.581 230.945Z"
        class="fill-[#B8B7B7]" />
      <path fill-rule="evenodd" clip-rule="evenodd"
        d="M812.057 230.945C813.461 230.945 814.599 232.085 814.599 233.485C814.599 234.885 813.461 236.026 812.057 236.026C810.654 236.026 809.516 234.885 809.516 233.485C809.516 232.085 810.654 230.945 812.057 230.945Z"
        class="fill-[#B8B7B7]" />
      <path fill-rule="evenodd" clip-rule="evenodd"
        d="M731.995 230.945C733.398 230.945 734.537 232.085 734.537 233.485C734.537 234.885 733.398 236.026 731.995 236.026C730.592 236.026 729.453 234.885 729.453 233.485C729.453 232.085 730.592 230.945 731.995 230.945Z"
        class="fill-[#B8B7B7]" />
      <path fill-rule="evenodd" clip-rule="evenodd"
        d="M776.479 230.945C777.882 230.945 779.021 232.085 779.021 233.485C779.021 234.885 777.882 236.026 776.479 236.026C775.076 236.026 773.938 234.885 773.938 233.485C773.938 232.085 775.076 230.945 776.479 230.945Z"
        class="fill-[#B8B7B7]" />
      <path fill-rule="evenodd" clip-rule="evenodd"
        d="M820.956 230.945C822.359 230.945 823.497 232.085 823.497 233.485C823.497 234.885 822.359 236.026 820.956 236.026C819.553 236.026 818.414 234.885 818.414 233.485C818.414 232.085 819.553 230.945 820.956 230.945Z"
        class="fill-[#B8B7B7]" />
      <path fill-rule="evenodd" clip-rule="evenodd"
        d="M785.37 230.945C786.773 230.945 787.911 232.085 787.911 233.485C787.911 234.885 786.773 236.026 785.37 236.026C783.967 236.026 782.828 234.885 782.828 233.485C782.828 232.085 783.967 230.945 785.37 230.945Z"
        class="fill-[#B8B7B7]" />
      <path fill-rule="evenodd" clip-rule="evenodd"
        d="M794.268 230.945C795.671 230.945 796.81 232.085 796.81 233.485C796.81 234.885 795.671 236.026 794.268 236.026C792.865 236.026 791.727 234.885 791.727 233.485C791.727 232.085 792.865 230.945 794.268 230.945Z"
        class="fill-[#B8B7B7]" />
      <path fill-rule="evenodd" clip-rule="evenodd"
        d="M803.167 230.945C804.57 230.945 805.708 232.085 805.708 233.485C805.708 234.885 804.57 236.026 803.167 236.026C801.763 236.026 800.625 234.885 800.625 233.485C800.625 232.085 801.763 230.945 803.167 230.945Z"
        class="fill-[#B8B7B7]" />
      <path fill-rule="evenodd" clip-rule="evenodd"
        d="M723.104 239.852C724.507 239.852 725.646 240.992 725.646 242.392C725.646 243.792 724.507 244.932 723.104 244.932C721.701 244.932 720.562 243.792 720.562 242.392C720.562 240.992 721.701 239.852 723.104 239.852Z"
        class="fill-[#B8B7B7]" />
      <path fill-rule="evenodd" clip-rule="evenodd"
        d="M812.057 239.852C813.461 239.852 814.599 240.992 814.599 242.392C814.599 243.792 813.461 244.932 812.057 244.932C810.654 244.932 809.516 243.792 809.516 242.392C809.516 240.992 810.654 239.852 812.057 239.852Z"
        class="fill-[#B8B7B7]" />
      <path fill-rule="evenodd" clip-rule="evenodd"
        d="M731.995 239.852C733.398 239.852 734.537 240.992 734.537 242.392C734.537 243.792 733.398 244.932 731.995 244.932C730.592 244.932 729.453 243.792 729.453 242.392C729.453 240.992 730.592 239.852 731.995 239.852Z"
        class="fill-[#B8B7B7]" />
      <path fill-rule="evenodd" clip-rule="evenodd"
        d="M773.964 239.852C775.367 239.852 776.505 240.992 776.505 242.392C776.505 243.792 775.367 244.932 773.964 244.932C772.56 244.932 771.422 243.792 771.422 242.392C771.422 240.992 772.56 239.852 773.964 239.852Z"
        class="fill-[#B8B7B7]" />
      <path fill-rule="evenodd" clip-rule="evenodd"
        d="M820.956 239.852C822.359 239.852 823.497 240.992 823.497 242.392C823.497 243.792 822.359 244.932 820.956 244.932C819.553 244.932 818.414 243.792 818.414 242.392C818.414 240.992 819.553 239.852 820.956 239.852Z"
        class="fill-[#B8B7B7]" />
      <path fill-rule="evenodd" clip-rule="evenodd"
        d="M740.893 239.852C742.297 239.852 743.435 240.992 743.435 242.392C743.435 243.792 742.297 244.932 740.893 244.932C739.49 244.932 738.352 243.792 738.352 242.392C738.352 240.992 739.49 239.852 740.893 239.852Z"
        class="fill-[#B8B7B7]" />
      <path fill-rule="evenodd" clip-rule="evenodd"
        d="M760.409 235.875C761.812 235.875 762.951 237.015 762.951 238.415C762.951 239.815 761.812 240.955 760.409 240.955C759.006 240.955 757.867 239.815 757.867 238.415C757.867 237.015 759.006 235.875 760.409 235.875Z"
        class="fill-[#B8B7B7]" />
      <path fill-rule="evenodd" clip-rule="evenodd"
        d="M731.995 248.398C733.398 248.398 734.537 249.539 734.537 250.939C734.537 252.339 733.398 253.479 731.995 253.479C730.592 253.479 729.453 252.339 729.453 250.939C729.453 249.539 730.592 248.398 731.995 248.398Z"
        class="fill-[#B8B7B7]" />
      <path fill-rule="evenodd" clip-rule="evenodd"
        d="M761.534 246.57C762.937 246.57 764.076 247.71 764.076 249.11C764.076 250.51 762.937 251.651 761.534 251.651C760.131 251.651 758.992 250.51 758.992 249.11C758.992 247.71 760.131 246.57 761.534 246.57Z"
        class="fill-[#B8B7B7]" />
      <g id="kalimantan" :class="[
        'group cursor-pointer transition-colors hover:fill-secondary',
        activeRegion === 'kalimantan' ? 'fill-secondary' : 'fill-[#B8B7B7]'
      ]" @mouseenter="handleClick($event, 'kalimantan')" @click="handleClick($event, 'kalimantan')">
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M544.854 115.062C546.257 115.062 547.396 116.204 547.396 117.604C547.396 119.004 546.257 120.144 544.854 120.144C543.451 120.144 542.312 119.004 542.312 117.604C542.312 116.204 543.451 115.062 544.854 115.062Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M545.182 124.039C546.586 124.039 547.724 125.179 547.724 126.579C547.724 127.979 546.586 129.119 545.182 129.119C543.779 129.119 542.641 127.979 542.641 126.579C542.641 125.179 543.779 124.039 545.182 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M500.706 36.4844C502.109 36.4844 503.247 37.6245 503.247 39.0245C503.247 40.4245 502.109 41.5646 500.706 41.5646C499.303 41.5646 498.164 40.4245 498.164 39.0245C498.164 37.6245 499.303 36.4844 500.706 36.4844Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M482.917 36.4688C484.32 36.4688 485.458 37.6089 485.458 39.0089C485.458 40.4089 484.32 41.549 482.917 41.549C481.513 41.549 480.375 40.4089 480.375 39.0089C480.375 37.6089 481.513 36.4688 482.917 36.4688Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M491.807 36.2422C493.211 36.2422 494.349 37.3823 494.349 38.7823C494.349 40.1823 493.211 41.3225 491.807 41.3225C490.404 41.3225 489.266 40.1823 489.266 38.7823C489.266 37.3823 490.404 36.2422 491.807 36.2422Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M500.706 43.8594C502.109 43.8594 503.247 44.9995 503.247 46.3995C503.247 47.7995 502.109 48.9396 500.706 48.9396C499.303 48.9396 498.164 47.7995 498.164 46.3995C498.164 44.9995 499.303 43.8594 500.706 43.8594Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M509.604 43.8594C511.007 43.8594 512.146 44.9995 512.146 46.3995C512.146 47.7995 511.007 48.9396 509.604 48.9396C508.201 48.9396 507.062 47.7995 507.062 46.3995C507.062 44.9995 508.201 43.8594 509.604 43.8594Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M517.276 43.8594C518.679 43.8594 519.818 44.9995 519.818 46.3995C519.818 47.7995 518.679 48.9396 517.276 48.9396C515.873 48.9396 514.734 47.7995 514.734 46.3995C514.734 44.9995 515.873 43.8594 517.276 43.8594Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M482.917 43.8594C484.32 43.8594 485.458 44.9995 485.458 46.3995C485.458 47.7995 484.32 48.9396 482.917 48.9396C481.513 48.9396 480.375 47.7995 480.375 46.3995C480.375 44.9995 481.513 43.8594 482.917 43.8594Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M491.807 43.8594C493.211 43.8594 494.349 44.9995 494.349 46.3995C494.349 47.7995 493.211 48.9396 491.807 48.9396C490.404 48.9396 489.266 47.7995 489.266 46.3995C489.266 44.9995 490.404 43.8594 491.807 43.8594Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M500.706 52.7656C502.109 52.7656 503.247 53.9058 503.247 55.3058C503.247 56.7058 502.109 57.8459 500.706 57.8459C499.303 57.8459 498.164 56.7058 498.164 55.3058C498.164 53.9058 499.303 52.7656 500.706 52.7656Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M509.604 52.7656C511.007 52.7656 512.146 53.9058 512.146 55.3058C512.146 56.7058 511.007 57.8459 509.604 57.8459C508.201 57.8459 507.062 56.7058 507.062 55.3058C507.062 53.9058 508.201 52.7656 509.604 52.7656Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M517.628 52.7656C519.031 52.7656 520.169 53.9058 520.169 55.3058C520.169 56.7058 519.031 57.8459 517.628 57.8459C516.224 57.8459 515.086 56.7058 515.086 55.3058C515.086 53.9058 516.224 52.7656 517.628 52.7656Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M482.917 52.7656C484.32 52.7656 485.458 53.9058 485.458 55.3058C485.458 56.7058 484.32 57.8459 482.917 57.8459C481.513 57.8459 480.375 56.7058 480.375 55.3058C480.375 53.9058 481.513 52.7656 482.917 52.7656Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M524.94 52.7656C526.343 52.7656 527.482 53.9058 527.482 55.3058C527.482 56.7058 526.343 57.8459 524.94 57.8459C523.537 57.8459 522.398 56.7058 522.398 55.3058C522.398 53.9058 523.537 52.7656 524.94 52.7656Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M475.432 48.3516C476.836 48.3516 477.974 49.4917 477.974 50.8917C477.974 52.2917 476.836 53.4318 475.432 53.4318C474.029 53.4318 472.891 52.2917 472.891 50.8917C472.891 49.4917 474.029 48.3516 475.432 48.3516Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M491.807 52.7656C493.211 52.7656 494.349 53.9058 494.349 55.3058C494.349 56.7058 493.211 57.8459 491.807 57.8459C490.404 57.8459 489.266 56.7058 489.266 55.3058C489.266 53.9058 490.404 52.7656 491.807 52.7656Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M500.706 61.6719C502.109 61.6719 503.247 62.812 503.247 64.212C503.247 65.612 502.109 66.7521 500.706 66.7521C499.303 66.7521 498.164 65.612 498.164 64.212C498.164 62.812 499.303 61.6719 500.706 61.6719Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M509.604 61.6719C511.007 61.6719 512.146 62.812 512.146 64.212C512.146 65.612 511.007 66.7521 509.604 66.7521C508.201 66.7521 507.062 65.612 507.062 64.212C507.062 62.812 508.201 61.6719 509.604 61.6719Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M518.495 61.6719C519.898 61.6719 521.036 62.812 521.036 64.212C521.036 65.612 519.898 66.7521 518.495 66.7521C517.092 66.7521 515.953 65.612 515.953 64.212C515.953 62.812 517.092 61.6719 518.495 61.6719Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M482.917 61.6719C484.32 61.6719 485.458 62.812 485.458 64.212C485.458 65.612 484.32 66.7521 482.917 66.7521C481.513 66.7521 480.375 65.612 480.375 64.212C480.375 62.812 481.513 61.6719 482.917 61.6719Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M491.807 61.6719C493.211 61.6719 494.349 62.812 494.349 64.212C494.349 65.612 493.211 66.7521 491.807 66.7521C490.404 66.7521 489.266 65.612 489.266 64.212C489.266 62.812 490.404 61.6719 491.807 61.6719Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M500.706 70.5859C502.109 70.5859 503.247 71.7261 503.247 73.1261C503.247 74.5261 502.109 75.6662 500.706 75.6662C499.303 75.6662 498.164 74.5261 498.164 73.1261C498.164 71.7261 499.303 70.5859 500.706 70.5859Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M509.604 70.5859C511.007 70.5859 512.146 71.7261 512.146 73.1261C512.146 74.5261 511.007 75.6662 509.604 75.6662C508.201 75.6662 507.062 74.5261 507.062 73.1261C507.062 71.7261 508.201 70.5859 509.604 70.5859Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M474.018 70.5859C475.421 70.5859 476.56 71.7261 476.56 73.1261C476.56 74.5261 475.421 75.6662 474.018 75.6662C472.615 75.6662 471.477 74.5261 471.477 73.1261C471.477 71.7261 472.615 70.5859 474.018 70.5859Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M518.495 70.5859C519.898 70.5859 521.036 71.7261 521.036 73.1261C521.036 74.5261 519.898 75.6662 518.495 75.6662C517.092 75.6662 515.953 74.5261 515.953 73.1261C515.953 71.7261 517.092 70.5859 518.495 70.5859Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M482.917 70.5859C484.32 70.5859 485.458 71.7261 485.458 73.1261C485.458 74.5261 484.32 75.6662 482.917 75.6662C481.513 75.6662 480.375 74.5261 480.375 73.1261C480.375 71.7261 481.513 70.5859 482.917 70.5859Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M491.807 70.5859C493.211 70.5859 494.349 71.7261 494.349 73.1261C494.349 74.5261 493.211 75.6662 491.807 75.6662C490.404 75.6662 489.266 74.5261 489.266 73.1261C489.266 71.7261 490.404 70.5859 491.807 70.5859Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M500.706 79.4922C502.109 79.4922 503.247 80.6323 503.247 82.0323C503.247 83.4323 502.109 84.5725 500.706 84.5725C499.303 84.5725 498.164 83.4323 498.164 82.0323C498.164 80.6323 499.303 79.4922 500.706 79.4922Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M509.604 79.4922C511.007 79.4922 512.146 80.6323 512.146 82.0323C512.146 83.4323 511.007 84.5725 509.604 84.5725C508.201 84.5725 507.062 83.4323 507.062 82.0323C507.062 80.6323 508.201 79.4922 509.604 79.4922Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M474.018 79.4922C475.421 79.4922 476.56 80.6323 476.56 82.0323C476.56 83.4323 475.421 84.5725 474.018 84.5725C472.615 84.5725 471.477 83.4323 471.477 82.0323C471.477 80.6323 472.615 79.4922 474.018 79.4922Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M518.495 79.4922C519.898 79.4922 521.036 80.6323 521.036 82.0323C521.036 83.4323 519.898 84.5725 518.495 84.5725C517.092 84.5725 515.953 83.4323 515.953 82.0323C515.953 80.6323 517.092 79.4922 518.495 79.4922Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M482.917 79.4922C484.32 79.4922 485.458 80.6323 485.458 82.0323C485.458 83.4323 484.32 84.5725 482.917 84.5725C481.513 84.5725 480.375 83.4323 480.375 82.0323C480.375 80.6323 481.513 79.4922 482.917 79.4922Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M527.393 79.4922C528.796 79.4922 529.935 80.6323 529.935 82.0323C529.935 83.4323 528.796 84.5725 527.393 84.5725C525.99 84.5725 524.852 83.4323 524.852 82.0323C524.852 80.6323 525.99 79.4922 527.393 79.4922Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M491.807 79.4922C493.211 79.4922 494.349 80.6323 494.349 82.0323C494.349 83.4323 493.211 84.5725 491.807 84.5725C490.404 84.5725 489.266 83.4323 489.266 82.0323C489.266 80.6323 490.404 79.4922 491.807 79.4922Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M500.706 88.3984C502.109 88.3984 503.247 89.5386 503.247 90.9386C503.247 92.3386 502.109 93.4787 500.706 93.4787C499.303 93.4787 498.164 92.3386 498.164 90.9386C498.164 89.5386 499.303 88.3984 500.706 88.3984Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M465.12 88.3984C466.523 88.3984 467.661 89.5386 467.661 90.9386C467.661 92.3386 466.523 93.4787 465.12 93.4787C463.717 93.4787 462.578 92.3386 462.578 90.9386C462.578 89.5386 463.717 88.3984 465.12 88.3984Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M509.604 88.3984C511.007 88.3984 512.146 89.5386 512.146 90.9386C512.146 92.3386 511.007 93.4787 509.604 93.4787C508.201 93.4787 507.062 92.3386 507.062 90.9386C507.062 89.5386 508.201 88.3984 509.604 88.3984Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M474.018 88.3984C475.421 88.3984 476.56 89.5386 476.56 90.9386C476.56 92.3386 475.421 93.4787 474.018 93.4787C472.615 93.4787 471.477 92.3386 471.477 90.9386C471.477 89.5386 472.615 88.3984 474.018 88.3984Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M518.495 88.3984C519.898 88.3984 521.036 89.5386 521.036 90.9386C521.036 92.3386 519.898 93.4787 518.495 93.4787C517.092 93.4787 515.953 92.3386 515.953 90.9386C515.953 89.5386 517.092 88.3984 518.495 88.3984Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M482.917 88.3984C484.32 88.3984 485.458 89.5386 485.458 90.9386C485.458 92.3386 484.32 93.4787 482.917 93.4787C481.513 93.4787 480.375 92.3386 480.375 90.9386C480.375 89.5386 481.513 88.3984 482.917 88.3984Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M527.393 88.3984C528.796 88.3984 529.935 89.5386 529.935 90.9386C529.935 92.3386 528.796 93.4787 527.393 93.4787C525.99 93.4787 524.852 92.3386 524.852 90.9386C524.852 89.5386 525.99 88.3984 527.393 88.3984Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M491.807 88.3984C493.211 88.3984 494.349 89.5386 494.349 90.9386C494.349 92.3386 493.211 93.4787 491.807 93.4787C490.404 93.4787 489.266 92.3386 489.266 90.9386C489.266 89.5386 490.404 88.3984 491.807 88.3984Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M500.706 97.3125C502.109 97.3125 503.247 98.4526 503.247 99.8526C503.247 101.253 502.109 102.393 500.706 102.393C499.303 102.393 498.164 101.253 498.164 99.8526C498.164 98.4526 499.303 97.3125 500.706 97.3125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M334.003 98.7031C335.406 98.7031 336.544 99.8433 336.544 101.243C336.544 102.643 335.406 103.783 334.003 103.783C332.599 103.783 331.461 102.643 331.461 101.243C331.461 99.8433 332.599 98.7031 334.003 98.7031Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M465.12 97.3125C466.523 97.3125 467.661 98.4526 467.661 99.8526C467.661 101.253 466.523 102.393 465.12 102.393C463.717 102.393 462.578 101.253 462.578 99.8526C462.578 98.4526 463.717 97.3125 465.12 97.3125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M509.604 97.3125C511.007 97.3125 512.146 98.4526 512.146 99.8526C512.146 101.253 511.007 102.393 509.604 102.393C508.201 102.393 507.062 101.253 507.062 99.8526C507.062 98.4526 508.201 97.3125 509.604 97.3125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M474.018 97.3125C475.421 97.3125 476.56 98.4526 476.56 99.8526C476.56 101.253 475.421 102.393 474.018 102.393C472.615 102.393 471.477 101.253 471.477 99.8526C471.477 98.4526 472.615 97.3125 474.018 97.3125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M518.495 97.3125C519.898 97.3125 521.036 98.4526 521.036 99.8526C521.036 101.253 519.898 102.393 518.495 102.393C517.092 102.393 515.953 101.253 515.953 99.8526C515.953 98.4526 517.092 97.3125 518.495 97.3125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M482.917 97.3125C484.32 97.3125 485.458 98.4526 485.458 99.8526C485.458 101.253 484.32 102.393 482.917 102.393C481.513 102.393 480.375 101.253 480.375 99.8526C480.375 98.4526 481.513 97.3125 482.917 97.3125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M527.393 97.3125C528.796 97.3125 529.935 98.4526 529.935 99.8526C529.935 101.253 528.796 102.393 527.393 102.393C525.99 102.393 524.852 101.253 524.852 99.8526C524.852 98.4526 525.99 97.3125 527.393 97.3125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M491.807 97.3125C493.211 97.3125 494.349 98.4526 494.349 99.8526C494.349 101.253 493.211 102.393 491.807 102.393C490.404 102.393 489.266 101.253 489.266 99.8526C489.266 98.4526 490.404 97.3125 491.807 97.3125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M457.05 107.148C458.453 107.148 459.591 108.289 459.591 109.689C459.591 111.089 458.453 112.229 457.05 112.229C455.646 112.229 454.508 111.089 454.508 109.689C454.508 108.289 455.646 107.148 457.05 107.148Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M500.706 106.219C502.109 106.219 503.247 107.359 503.247 108.759C503.247 110.159 502.109 111.299 500.706 111.299C499.303 111.299 498.164 110.159 498.164 108.759C498.164 107.359 499.303 106.219 500.706 106.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M327.76 106.219C329.164 106.219 330.302 107.359 330.302 108.759C330.302 110.159 329.164 111.299 327.76 111.299C326.357 111.299 325.219 110.159 325.219 108.759C325.219 107.359 326.357 106.219 327.76 106.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M465.12 106.219C466.523 106.219 467.661 107.359 467.661 108.759C467.661 110.159 466.523 111.299 465.12 111.299C463.717 111.299 462.578 110.159 462.578 108.759C462.578 107.359 463.717 106.219 465.12 106.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M509.604 106.219C511.007 106.219 512.146 107.359 512.146 108.759C512.146 110.159 511.007 111.299 509.604 111.299C508.201 111.299 507.062 110.159 507.062 108.759C507.062 107.359 508.201 106.219 509.604 106.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M336.651 106.219C338.054 106.219 339.193 107.359 339.193 108.759C339.193 110.159 338.054 111.299 336.651 111.299C335.248 111.299 334.109 110.159 334.109 108.759C334.109 107.359 335.248 106.219 336.651 106.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M474.018 106.219C475.421 106.219 476.56 107.359 476.56 108.759C476.56 110.159 475.421 111.299 474.018 111.299C472.615 111.299 471.477 110.159 471.477 108.759C471.477 107.359 472.615 106.219 474.018 106.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M518.495 106.219C519.898 106.219 521.036 107.359 521.036 108.759C521.036 110.159 519.898 111.299 518.495 111.299C517.092 111.299 515.953 110.159 515.953 108.759C515.953 107.359 517.092 106.219 518.495 106.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M482.917 106.219C484.32 106.219 485.458 107.359 485.458 108.759C485.458 110.159 484.32 111.299 482.917 111.299C481.513 111.299 480.375 110.159 480.375 108.759C480.375 107.359 481.513 106.219 482.917 106.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M527.393 106.219C528.796 106.219 529.935 107.359 529.935 108.759C529.935 110.159 528.796 111.299 527.393 111.299C525.99 111.299 524.852 110.159 524.852 108.759C524.852 107.359 525.99 106.219 527.393 106.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M407.089 109.328C408.492 109.328 409.63 110.468 409.63 111.868C409.63 113.268 408.492 114.408 407.089 114.408C405.685 114.408 404.547 113.268 404.547 111.868C404.547 110.468 405.685 109.328 407.089 109.328Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M491.807 106.219C493.211 106.219 494.349 107.359 494.349 108.759C494.349 110.159 493.211 111.299 491.807 111.299C490.404 111.299 489.266 110.159 489.266 108.759C489.266 107.359 490.404 106.219 491.807 106.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M534.979 106.539C536.382 106.539 537.521 107.679 537.521 109.079C537.521 110.479 536.382 111.619 534.979 111.619C533.576 111.619 532.438 110.479 532.438 109.079C532.438 107.679 533.576 106.539 534.979 106.539Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M411.745 115.125C413.148 115.125 414.287 116.265 414.287 117.665C414.287 119.065 413.148 120.205 411.745 120.205C410.342 120.205 409.203 119.065 409.203 117.665C409.203 116.265 410.342 115.125 411.745 115.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M456.221 115.125C457.625 115.125 458.763 116.265 458.763 117.665C458.763 119.065 457.625 120.205 456.221 120.205C454.818 120.205 453.68 119.065 453.68 117.665C453.68 116.265 454.818 115.125 456.221 115.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M500.706 115.125C502.109 115.125 503.247 116.265 503.247 117.665C503.247 119.065 502.109 120.205 500.706 120.205C499.303 120.205 498.164 119.065 498.164 117.665C498.164 116.265 499.303 115.125 500.706 115.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M331.682 115.125C333.086 115.125 334.224 116.265 334.224 117.665C334.224 119.065 333.086 120.205 331.682 120.205C330.279 120.205 329.141 119.065 329.141 117.665C329.141 116.265 330.279 115.125 331.682 115.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M420.643 115.125C422.046 115.125 423.185 116.265 423.185 117.665C423.185 119.065 422.046 120.205 420.643 120.205C419.24 120.205 418.102 119.065 418.102 117.665C418.102 116.265 419.24 115.125 420.643 115.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M465.12 115.125C466.523 115.125 467.661 116.265 467.661 117.665C467.661 119.065 466.523 120.205 465.12 120.205C463.717 120.205 462.578 119.065 462.578 117.665C462.578 116.265 463.717 115.125 465.12 115.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M509.604 115.125C511.007 115.125 512.146 116.265 512.146 117.665C512.146 119.065 511.007 120.205 509.604 120.205C508.201 120.205 507.062 119.065 507.062 117.665C507.062 116.265 508.201 115.125 509.604 115.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M340.581 115.125C341.984 115.125 343.122 116.265 343.122 117.665C343.122 119.065 341.984 120.205 340.581 120.205C339.178 120.205 338.039 119.065 338.039 117.665C338.039 116.265 339.178 115.125 340.581 115.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M474.018 115.125C475.421 115.125 476.56 116.265 476.56 117.665C476.56 119.065 475.421 120.205 474.018 120.205C472.615 120.205 471.477 119.065 471.477 117.665C471.477 116.265 472.615 115.125 474.018 115.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M518.495 115.125C519.898 115.125 521.036 116.265 521.036 117.665C521.036 119.065 519.898 120.205 518.495 120.205C517.092 120.205 515.953 119.065 515.953 117.665C515.953 116.265 517.092 115.125 518.495 115.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M438.432 115.125C439.836 115.125 440.974 116.265 440.974 117.665C440.974 119.065 439.836 120.205 438.432 120.205C437.029 120.205 435.891 119.065 435.891 117.665C435.891 116.265 437.029 115.125 438.432 115.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M482.917 115.125C484.32 115.125 485.458 116.265 485.458 117.665C485.458 119.065 484.32 120.205 482.917 120.205C481.513 120.205 480.375 119.065 480.375 117.665C480.375 116.265 481.513 115.125 482.917 115.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M527.393 115.125C528.796 115.125 529.935 116.265 529.935 117.665C529.935 119.065 528.796 120.205 527.393 120.205C525.99 120.205 524.852 119.065 524.852 117.665C524.852 116.265 525.99 115.125 527.393 115.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M402.846 115.125C404.25 115.125 405.388 116.265 405.388 117.665C405.388 119.065 404.25 120.205 402.846 120.205C401.443 120.205 400.305 119.065 400.305 117.665C400.305 116.265 401.443 115.125 402.846 115.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M447.331 115.125C448.734 115.125 449.872 116.265 449.872 117.665C449.872 119.065 448.734 120.205 447.331 120.205C445.928 120.205 444.789 119.065 444.789 117.665C444.789 116.265 445.928 115.125 447.331 115.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M491.807 115.125C493.211 115.125 494.349 116.265 494.349 117.665C494.349 119.065 493.211 120.205 491.807 120.205C490.404 120.205 489.266 119.065 489.266 117.665C489.266 116.265 490.404 115.125 491.807 115.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M536.292 115.125C537.695 115.125 538.833 116.265 538.833 117.665C538.833 119.065 537.695 120.205 536.292 120.205C534.888 120.205 533.75 119.065 533.75 117.665C533.75 116.265 534.888 115.125 536.292 115.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M323.503 124.039C324.906 124.039 326.044 125.179 326.044 126.579C326.044 127.979 324.906 129.119 323.503 129.119C322.099 129.119 320.961 127.979 320.961 126.579C320.961 125.179 322.099 124.039 323.503 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M367.268 124.039C368.672 124.039 369.81 125.179 369.81 126.579C369.81 127.979 368.672 129.119 367.268 129.119C365.865 129.119 364.727 127.979 364.727 126.579C364.727 125.179 365.865 124.039 367.268 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M411.745 124.039C413.148 124.039 414.287 125.179 414.287 126.579C414.287 127.979 413.148 129.119 411.745 129.119C410.342 129.119 409.203 127.979 409.203 126.579C409.203 125.179 410.342 124.039 411.745 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M456.221 124.039C457.625 124.039 458.763 125.179 458.763 126.579C458.763 127.979 457.625 129.119 456.221 129.119C454.818 129.119 453.68 127.979 453.68 126.579C453.68 125.179 454.818 124.039 456.221 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M500.706 124.039C502.109 124.039 503.247 125.179 503.247 126.579C503.247 127.979 502.109 129.119 500.706 129.119C499.303 129.119 498.164 127.979 498.164 126.579C498.164 125.179 499.303 124.039 500.706 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M331.682 124.039C333.086 124.039 334.224 125.179 334.224 126.579C334.224 127.979 333.086 129.119 331.682 129.119C330.279 129.119 329.141 127.979 329.141 126.579C329.141 125.179 330.279 124.039 331.682 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M376.159 124.039C377.562 124.039 378.701 125.179 378.701 126.579C378.701 127.979 377.562 129.119 376.159 129.119C374.756 129.119 373.617 127.979 373.617 126.579C373.617 125.179 374.756 124.039 376.159 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M420.643 124.039C422.046 124.039 423.185 125.179 423.185 126.579C423.185 127.979 422.046 129.119 420.643 129.119C419.24 129.119 418.102 127.979 418.102 126.579C418.102 125.179 419.24 124.039 420.643 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M465.12 124.039C466.523 124.039 467.661 125.179 467.661 126.579C467.661 127.979 466.523 129.119 465.12 129.119C463.717 129.119 462.578 127.979 462.578 126.579C462.578 125.179 463.717 124.039 465.12 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M509.604 124.039C511.007 124.039 512.146 125.179 512.146 126.579C512.146 127.979 511.007 129.119 509.604 129.119C508.201 129.119 507.062 127.979 507.062 126.579C507.062 125.179 508.201 124.039 509.604 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M340.581 124.039C341.984 124.039 343.122 125.179 343.122 126.579C343.122 127.979 341.984 129.119 340.581 129.119C339.178 129.119 338.039 127.979 338.039 126.579C338.039 125.179 339.178 124.039 340.581 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M385.057 124.039C386.461 124.039 387.599 125.179 387.599 126.579C387.599 127.979 386.461 129.119 385.057 129.119C383.654 129.119 382.516 127.979 382.516 126.579C382.516 125.179 383.654 124.039 385.057 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M429.534 124.039C430.937 124.039 432.076 125.179 432.076 126.579C432.076 127.979 430.937 129.119 429.534 129.119C428.131 129.119 426.992 127.979 426.992 126.579C426.992 125.179 428.131 124.039 429.534 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M474.018 124.039C475.421 124.039 476.56 125.179 476.56 126.579C476.56 127.979 475.421 129.119 474.018 129.119C472.615 129.119 471.477 127.979 471.477 126.579C471.477 125.179 472.615 124.039 474.018 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M518.495 124.039C519.898 124.039 521.036 125.179 521.036 126.579C521.036 127.979 519.898 129.119 518.495 129.119C517.092 129.119 515.953 127.979 515.953 126.579C515.953 125.179 517.092 124.039 518.495 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M349.471 124.039C350.875 124.039 352.013 125.179 352.013 126.579C352.013 127.979 350.875 129.119 349.471 129.119C348.068 129.119 346.93 127.979 346.93 126.579C346.93 125.179 348.068 124.039 349.471 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M393.956 124.039C395.359 124.039 396.497 125.179 396.497 126.579C396.497 127.979 395.359 129.119 393.956 129.119C392.553 129.119 391.414 127.979 391.414 126.579C391.414 125.179 392.553 124.039 393.956 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M438.432 124.039C439.836 124.039 440.974 125.179 440.974 126.579C440.974 127.979 439.836 129.119 438.432 129.119C437.029 129.119 435.891 127.979 435.891 126.579C435.891 125.179 437.029 124.039 438.432 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M482.917 124.039C484.32 124.039 485.458 125.179 485.458 126.579C485.458 127.979 484.32 129.119 482.917 129.119C481.513 129.119 480.375 127.979 480.375 126.579C480.375 125.179 481.513 124.039 482.917 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M527.393 124.039C528.796 124.039 529.935 125.179 529.935 126.579C529.935 127.979 528.796 129.119 527.393 129.119C525.99 129.119 524.852 127.979 524.852 126.579C524.852 125.179 525.99 124.039 527.393 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M358.37 124.039C359.773 124.039 360.912 125.179 360.912 126.579C360.912 127.979 359.773 129.119 358.37 129.119C356.967 129.119 355.828 127.979 355.828 126.579C355.828 125.179 356.967 124.039 358.37 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M402.846 124.039C404.25 124.039 405.388 125.179 405.388 126.579C405.388 127.979 404.25 129.119 402.846 129.119C401.443 129.119 400.305 127.979 400.305 126.579C400.305 125.179 401.443 124.039 402.846 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M447.331 124.039C448.734 124.039 449.872 125.179 449.872 126.579C449.872 127.979 448.734 129.119 447.331 129.119C445.928 129.119 444.789 127.979 444.789 126.579C444.789 125.179 445.928 124.039 447.331 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M491.807 124.039C493.211 124.039 494.349 125.179 494.349 126.579C494.349 127.979 493.211 129.119 491.807 129.119C490.404 129.119 489.266 127.979 489.266 126.579C489.266 125.179 490.404 124.039 491.807 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M536.292 124.039C537.695 124.039 538.833 125.179 538.833 126.579C538.833 127.979 537.695 129.119 536.292 129.119C534.888 129.119 533.75 127.979 533.75 126.579C533.75 125.179 534.888 124.039 536.292 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M322.784 132.945C324.187 132.945 325.326 134.085 325.326 135.485C325.326 136.885 324.187 138.026 322.784 138.026C321.381 138.026 320.242 136.885 320.242 135.485C320.242 134.085 321.381 132.945 322.784 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M367.268 132.945C368.672 132.945 369.81 134.085 369.81 135.485C369.81 136.885 368.672 138.026 367.268 138.026C365.865 138.026 364.727 136.885 364.727 135.485C364.727 134.085 365.865 132.945 367.268 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M411.745 132.945C413.148 132.945 414.287 134.085 414.287 135.485C414.287 136.885 413.148 138.026 411.745 138.026C410.342 138.026 409.203 136.885 409.203 135.485C409.203 134.085 410.342 132.945 411.745 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M456.221 132.945C457.625 132.945 458.763 134.085 458.763 135.485C458.763 136.885 457.625 138.026 456.221 138.026C454.818 138.026 453.68 136.885 453.68 135.485C453.68 134.085 454.818 132.945 456.221 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M500.706 132.945C502.109 132.945 503.247 134.085 503.247 135.485C503.247 136.885 502.109 138.026 500.706 138.026C499.303 138.026 498.164 136.885 498.164 135.485C498.164 134.085 499.303 132.945 500.706 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M331.682 132.945C333.086 132.945 334.224 134.085 334.224 135.485C334.224 136.885 333.086 138.026 331.682 138.026C330.279 138.026 329.141 136.885 329.141 135.485C329.141 134.085 330.279 132.945 331.682 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M376.159 132.945C377.562 132.945 378.701 134.085 378.701 135.485C378.701 136.885 377.562 138.026 376.159 138.026C374.756 138.026 373.617 136.885 373.617 135.485C373.617 134.085 374.756 132.945 376.159 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M420.643 132.945C422.046 132.945 423.185 134.085 423.185 135.485C423.185 136.885 422.046 138.026 420.643 138.026C419.24 138.026 418.102 136.885 418.102 135.485C418.102 134.085 419.24 132.945 420.643 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M465.12 132.945C466.523 132.945 467.661 134.085 467.661 135.485C467.661 136.885 466.523 138.026 465.12 138.026C463.717 138.026 462.578 136.885 462.578 135.485C462.578 134.085 463.717 132.945 465.12 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M509.604 132.945C511.007 132.945 512.146 134.085 512.146 135.485C512.146 136.885 511.007 138.026 509.604 138.026C508.201 138.026 507.062 136.885 507.062 135.485C507.062 134.085 508.201 132.945 509.604 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M340.581 132.945C341.984 132.945 343.122 134.085 343.122 135.485C343.122 136.885 341.984 138.026 340.581 138.026C339.178 138.026 338.039 136.885 338.039 135.485C338.039 134.085 339.178 132.945 340.581 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M385.057 132.945C386.461 132.945 387.599 134.085 387.599 135.485C387.599 136.885 386.461 138.026 385.057 138.026C383.654 138.026 382.516 136.885 382.516 135.485C382.516 134.085 383.654 132.945 385.057 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M429.534 132.945C430.937 132.945 432.076 134.085 432.076 135.485C432.076 136.885 430.937 138.026 429.534 138.026C428.131 138.026 426.992 136.885 426.992 135.485C426.992 134.085 428.131 132.945 429.534 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M474.018 132.945C475.421 132.945 476.56 134.085 476.56 135.485C476.56 136.885 475.421 138.026 474.018 138.026C472.615 138.026 471.477 136.885 471.477 135.485C471.477 134.085 472.615 132.945 474.018 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M518.495 132.945C519.898 132.945 521.036 134.085 521.036 135.485C521.036 136.885 519.898 138.026 518.495 138.026C517.092 138.026 515.953 136.885 515.953 135.485C515.953 134.085 517.092 132.945 518.495 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M349.471 132.945C350.875 132.945 352.013 134.085 352.013 135.485C352.013 136.885 350.875 138.026 349.471 138.026C348.068 138.026 346.93 136.885 346.93 135.485C346.93 134.085 348.068 132.945 349.471 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M393.956 132.945C395.359 132.945 396.497 134.085 396.497 135.485C396.497 136.885 395.359 138.026 393.956 138.026C392.553 138.026 391.414 136.885 391.414 135.485C391.414 134.085 392.553 132.945 393.956 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M438.432 132.945C439.836 132.945 440.974 134.085 440.974 135.485C440.974 136.885 439.836 138.026 438.432 138.026C437.029 138.026 435.891 136.885 435.891 135.485C435.891 134.085 437.029 132.945 438.432 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M482.917 132.945C484.32 132.945 485.458 134.085 485.458 135.485C485.458 136.885 484.32 138.026 482.917 138.026C481.513 138.026 480.375 136.885 480.375 135.485C480.375 134.085 481.513 132.945 482.917 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M358.37 132.945C359.773 132.945 360.912 134.085 360.912 135.485C360.912 136.885 359.773 138.026 358.37 138.026C356.967 138.026 355.828 136.885 355.828 135.485C355.828 134.085 356.967 132.945 358.37 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M402.846 132.945C404.25 132.945 405.388 134.085 405.388 135.485C405.388 136.885 404.25 138.026 402.846 138.026C401.443 138.026 400.305 136.885 400.305 135.485C400.305 134.085 401.443 132.945 402.846 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M447.331 132.945C448.734 132.945 449.872 134.085 449.872 135.485C449.872 136.885 448.734 138.026 447.331 138.026C445.928 138.026 444.789 136.885 444.789 135.485C444.789 134.085 445.928 132.945 447.331 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M491.807 132.945C493.211 132.945 494.349 134.085 494.349 135.485C494.349 136.885 493.211 138.026 491.807 138.026C490.404 138.026 489.266 136.885 489.266 135.485C489.266 134.085 490.404 132.945 491.807 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M367.268 141.852C368.672 141.852 369.81 142.992 369.81 144.392C369.81 145.792 368.672 146.932 367.268 146.932C365.865 146.932 364.727 145.792 364.727 144.392C364.727 142.992 365.865 141.852 367.268 141.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M411.745 141.852C413.148 141.852 414.287 142.992 414.287 144.392C414.287 145.792 413.148 146.932 411.745 146.932C410.342 146.932 409.203 145.792 409.203 144.392C409.203 142.992 410.342 141.852 411.745 141.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M456.221 141.852C457.625 141.852 458.763 142.992 458.763 144.392C458.763 145.792 457.625 146.932 456.221 146.932C454.818 146.932 453.68 145.792 453.68 144.392C453.68 142.992 454.818 141.852 456.221 141.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M500.706 141.852C502.109 141.852 503.247 142.992 503.247 144.392C503.247 145.792 502.109 146.932 500.706 146.932C499.303 146.932 498.164 145.792 498.164 144.392C498.164 142.992 499.303 141.852 500.706 141.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M331.682 141.852C333.086 141.852 334.224 142.992 334.224 144.392C334.224 145.792 333.086 146.932 331.682 146.932C330.279 146.932 329.141 145.792 329.141 144.392C329.141 142.992 330.279 141.852 331.682 141.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M376.159 141.852C377.562 141.852 378.701 142.992 378.701 144.392C378.701 145.792 377.562 146.932 376.159 146.932C374.756 146.932 373.617 145.792 373.617 144.392C373.617 142.992 374.756 141.852 376.159 141.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M420.643 141.852C422.046 141.852 423.185 142.992 423.185 144.392C423.185 145.792 422.046 146.932 420.643 146.932C419.24 146.932 418.102 145.792 418.102 144.392C418.102 142.992 419.24 141.852 420.643 141.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M465.12 141.852C466.523 141.852 467.661 142.992 467.661 144.392C467.661 145.792 466.523 146.932 465.12 146.932C463.717 146.932 462.578 145.792 462.578 144.392C462.578 142.992 463.717 141.852 465.12 141.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M509.604 141.852C511.007 141.852 512.146 142.992 512.146 144.392C512.146 145.792 511.007 146.932 509.604 146.932C508.201 146.932 507.062 145.792 507.062 144.392C507.062 142.992 508.201 141.852 509.604 141.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M340.581 141.852C341.984 141.852 343.122 142.992 343.122 144.392C343.122 145.792 341.984 146.932 340.581 146.932C339.178 146.932 338.039 145.792 338.039 144.392C338.039 142.992 339.178 141.852 340.581 141.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M385.057 141.852C386.461 141.852 387.599 142.992 387.599 144.392C387.599 145.792 386.461 146.932 385.057 146.932C383.654 146.932 382.516 145.792 382.516 144.392C382.516 142.992 383.654 141.852 385.057 141.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M429.534 141.852C430.937 141.852 432.076 142.992 432.076 144.392C432.076 145.792 430.937 146.932 429.534 146.932C428.131 146.932 426.992 145.792 426.992 144.392C426.992 142.992 428.131 141.852 429.534 141.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M474.018 141.852C475.421 141.852 476.56 142.992 476.56 144.392C476.56 145.792 475.421 146.932 474.018 146.932C472.615 146.932 471.477 145.792 471.477 144.392C471.477 142.992 472.615 141.852 474.018 141.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M518.495 141.852C519.898 141.852 521.036 142.992 521.036 144.392C521.036 145.792 519.898 146.932 518.495 146.932C517.092 146.932 515.953 145.792 515.953 144.392C515.953 142.992 517.092 141.852 518.495 141.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M349.471 141.852C350.875 141.852 352.013 142.992 352.013 144.392C352.013 145.792 350.875 146.932 349.471 146.932C348.068 146.932 346.93 145.792 346.93 144.392C346.93 142.992 348.068 141.852 349.471 141.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M393.956 141.852C395.359 141.852 396.497 142.992 396.497 144.392C396.497 145.792 395.359 146.932 393.956 146.932C392.553 146.932 391.414 145.792 391.414 144.392C391.414 142.992 392.553 141.852 393.956 141.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M438.432 141.852C439.836 141.852 440.974 142.992 440.974 144.392C440.974 145.792 439.836 146.932 438.432 146.932C437.029 146.932 435.891 145.792 435.891 144.392C435.891 142.992 437.029 141.852 438.432 141.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M482.917 141.852C484.32 141.852 485.458 142.992 485.458 144.392C485.458 145.792 484.32 146.932 482.917 146.932C481.513 146.932 480.375 145.792 480.375 144.392C480.375 142.992 481.513 141.852 482.917 141.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M358.37 141.852C359.773 141.852 360.912 142.992 360.912 144.392C360.912 145.792 359.773 146.932 358.37 146.932C356.967 146.932 355.828 145.792 355.828 144.392C355.828 142.992 356.967 141.852 358.37 141.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M402.846 141.852C404.25 141.852 405.388 142.992 405.388 144.392C405.388 145.792 404.25 146.932 402.846 146.932C401.443 146.932 400.305 145.792 400.305 144.392C400.305 142.992 401.443 141.852 402.846 141.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M447.331 141.852C448.734 141.852 449.872 142.992 449.872 144.392C449.872 145.792 448.734 146.932 447.331 146.932C445.928 146.932 444.789 145.792 444.789 144.392C444.789 142.992 445.928 141.852 447.331 141.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M491.807 141.852C493.211 141.852 494.349 142.992 494.349 144.392C494.349 145.792 493.211 146.932 491.807 146.932C490.404 146.932 489.266 145.792 489.266 144.392C489.266 142.992 490.404 141.852 491.807 141.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M367.268 150.766C368.672 150.766 369.81 151.906 369.81 153.306C369.81 154.706 368.672 155.846 367.268 155.846C365.865 155.846 364.727 154.706 364.727 153.306C364.727 151.906 365.865 150.766 367.268 150.766Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M411.745 150.766C413.148 150.766 414.287 151.906 414.287 153.306C414.287 154.706 413.148 155.846 411.745 155.846C410.342 155.846 409.203 154.706 409.203 153.306C409.203 151.906 410.342 150.766 411.745 150.766Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M456.221 150.766C457.625 150.766 458.763 151.906 458.763 153.306C458.763 154.706 457.625 155.846 456.221 155.846C454.818 155.846 453.68 154.706 453.68 153.306C453.68 151.906 454.818 150.766 456.221 150.766Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M500.706 150.766C502.109 150.766 503.247 151.906 503.247 153.306C503.247 154.706 502.109 155.846 500.706 155.846C499.303 155.846 498.164 154.706 498.164 153.306C498.164 151.906 499.303 150.766 500.706 150.766Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M331.682 150.766C333.086 150.766 334.224 151.906 334.224 153.306C334.224 154.706 333.086 155.846 331.682 155.846C330.279 155.846 329.141 154.706 329.141 153.306C329.141 151.906 330.279 150.766 331.682 150.766Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M376.159 150.766C377.562 150.766 378.701 151.906 378.701 153.306C378.701 154.706 377.562 155.846 376.159 155.846C374.756 155.846 373.617 154.706 373.617 153.306C373.617 151.906 374.756 150.766 376.159 150.766Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M420.643 150.766C422.046 150.766 423.185 151.906 423.185 153.306C423.185 154.706 422.046 155.846 420.643 155.846C419.24 155.846 418.102 154.706 418.102 153.306C418.102 151.906 419.24 150.766 420.643 150.766Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M465.12 150.766C466.523 150.766 467.661 151.906 467.661 153.306C467.661 154.706 466.523 155.846 465.12 155.846C463.717 155.846 462.578 154.706 462.578 153.306C462.578 151.906 463.717 150.766 465.12 150.766Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M509.604 150.766C511.007 150.766 512.146 151.906 512.146 153.306C512.146 154.706 511.007 155.846 509.604 155.846C508.201 155.846 507.062 154.706 507.062 153.306C507.062 151.906 508.201 150.766 509.604 150.766Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M340.581 150.766C341.984 150.766 343.122 151.906 343.122 153.306C343.122 154.706 341.984 155.846 340.581 155.846C339.178 155.846 338.039 154.706 338.039 153.306C338.039 151.906 339.178 150.766 340.581 150.766Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M385.057 150.766C386.461 150.766 387.599 151.906 387.599 153.306C387.599 154.706 386.461 155.846 385.057 155.846C383.654 155.846 382.516 154.706 382.516 153.306C382.516 151.906 383.654 150.766 385.057 150.766Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M429.534 150.766C430.937 150.766 432.076 151.906 432.076 153.306C432.076 154.706 430.937 155.846 429.534 155.846C428.131 155.846 426.992 154.706 426.992 153.306C426.992 151.906 428.131 150.766 429.534 150.766Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M474.018 150.766C475.421 150.766 476.56 151.906 476.56 153.306C476.56 154.706 475.421 155.846 474.018 155.846C472.615 155.846 471.477 154.706 471.477 153.306C471.477 151.906 472.615 150.766 474.018 150.766Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M518.495 150.766C519.898 150.766 521.036 151.906 521.036 153.306C521.036 154.706 519.898 155.846 518.495 155.846C517.092 155.846 515.953 154.706 515.953 153.306C515.953 151.906 517.092 150.766 518.495 150.766Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M349.471 150.766C350.875 150.766 352.013 151.906 352.013 153.306C352.013 154.706 350.875 155.846 349.471 155.846C348.068 155.846 346.93 154.706 346.93 153.306C346.93 151.906 348.068 150.766 349.471 150.766Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M393.956 150.766C395.359 150.766 396.497 151.906 396.497 153.306C396.497 154.706 395.359 155.846 393.956 155.846C392.553 155.846 391.414 154.706 391.414 153.306C391.414 151.906 392.553 150.766 393.956 150.766Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M438.432 150.766C439.836 150.766 440.974 151.906 440.974 153.306C440.974 154.706 439.836 155.846 438.432 155.846C437.029 155.846 435.891 154.706 435.891 153.306C435.891 151.906 437.029 150.766 438.432 150.766Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M482.917 150.766C484.32 150.766 485.458 151.906 485.458 153.306C485.458 154.706 484.32 155.846 482.917 155.846C481.513 155.846 480.375 154.706 480.375 153.306C480.375 151.906 481.513 150.766 482.917 150.766Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M358.37 150.766C359.773 150.766 360.912 151.906 360.912 153.306C360.912 154.706 359.773 155.846 358.37 155.846C356.967 155.846 355.828 154.706 355.828 153.306C355.828 151.906 356.967 150.766 358.37 150.766Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M402.846 150.766C404.25 150.766 405.388 151.906 405.388 153.306C405.388 154.706 404.25 155.846 402.846 155.846C401.443 155.846 400.305 154.706 400.305 153.306C400.305 151.906 401.443 150.766 402.846 150.766Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M447.331 150.766C448.734 150.766 449.872 151.906 449.872 153.306C449.872 154.706 448.734 155.846 447.331 155.846C445.928 155.846 444.789 154.706 444.789 153.306C444.789 151.906 445.928 150.766 447.331 150.766Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M491.807 150.766C493.211 150.766 494.349 151.906 494.349 153.306C494.349 154.706 493.211 155.846 491.807 155.846C490.404 155.846 489.266 154.706 489.266 153.306C489.266 151.906 490.404 150.766 491.807 150.766Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M367.268 159.672C368.672 159.672 369.81 160.812 369.81 162.212C369.81 163.612 368.672 164.752 367.268 164.752C365.865 164.752 364.727 163.612 364.727 162.212C364.727 160.812 365.865 159.672 367.268 159.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M411.745 159.672C413.148 159.672 414.287 160.812 414.287 162.212C414.287 163.612 413.148 164.752 411.745 164.752C410.342 164.752 409.203 163.612 409.203 162.212C409.203 160.812 410.342 159.672 411.745 159.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M456.221 159.672C457.625 159.672 458.763 160.812 458.763 162.212C458.763 163.612 457.625 164.752 456.221 164.752C454.818 164.752 453.68 163.612 453.68 162.212C453.68 160.812 454.818 159.672 456.221 159.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M500.706 159.672C502.109 159.672 503.247 160.812 503.247 162.212C503.247 163.612 502.109 164.752 500.706 164.752C499.303 164.752 498.164 163.612 498.164 162.212C498.164 160.812 499.303 159.672 500.706 159.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M331.682 159.672C333.086 159.672 334.224 160.812 334.224 162.212C334.224 163.612 333.086 164.752 331.682 164.752C330.279 164.752 329.141 163.612 329.141 162.212C329.141 160.812 330.279 159.672 331.682 159.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M376.159 159.672C377.562 159.672 378.701 160.812 378.701 162.212C378.701 163.612 377.562 164.752 376.159 164.752C374.756 164.752 373.617 163.612 373.617 162.212C373.617 160.812 374.756 159.672 376.159 159.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M420.643 159.672C422.046 159.672 423.185 160.812 423.185 162.212C423.185 163.612 422.046 164.752 420.643 164.752C419.24 164.752 418.102 163.612 418.102 162.212C418.102 160.812 419.24 159.672 420.643 159.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M465.12 159.672C466.523 159.672 467.661 160.812 467.661 162.212C467.661 163.612 466.523 164.752 465.12 164.752C463.717 164.752 462.578 163.612 462.578 162.212C462.578 160.812 463.717 159.672 465.12 159.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M509.604 159.672C511.007 159.672 512.146 160.812 512.146 162.212C512.146 163.612 511.007 164.752 509.604 164.752C508.201 164.752 507.062 163.612 507.062 162.212C507.062 160.812 508.201 159.672 509.604 159.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M340.581 159.672C341.984 159.672 343.122 160.812 343.122 162.212C343.122 163.612 341.984 164.752 340.581 164.752C339.178 164.752 338.039 163.612 338.039 162.212C338.039 160.812 339.178 159.672 340.581 159.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M385.057 159.672C386.461 159.672 387.599 160.812 387.599 162.212C387.599 163.612 386.461 164.752 385.057 164.752C383.654 164.752 382.516 163.612 382.516 162.212C382.516 160.812 383.654 159.672 385.057 159.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M429.534 159.672C430.937 159.672 432.076 160.812 432.076 162.212C432.076 163.612 430.937 164.752 429.534 164.752C428.131 164.752 426.992 163.612 426.992 162.212C426.992 160.812 428.131 159.672 429.534 159.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M474.018 159.672C475.421 159.672 476.56 160.812 476.56 162.212C476.56 163.612 475.421 164.752 474.018 164.752C472.615 164.752 471.477 163.612 471.477 162.212C471.477 160.812 472.615 159.672 474.018 159.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M518.495 159.672C519.898 159.672 521.036 160.812 521.036 162.212C521.036 163.612 519.898 164.752 518.495 164.752C517.092 164.752 515.953 163.612 515.953 162.212C515.953 160.812 517.092 159.672 518.495 159.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M349.471 159.672C350.875 159.672 352.013 160.812 352.013 162.212C352.013 163.612 350.875 164.752 349.471 164.752C348.068 164.752 346.93 163.612 346.93 162.212C346.93 160.812 348.068 159.672 349.471 159.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M393.956 159.672C395.359 159.672 396.497 160.812 396.497 162.212C396.497 163.612 395.359 164.752 393.956 164.752C392.553 164.752 391.414 163.612 391.414 162.212C391.414 160.812 392.553 159.672 393.956 159.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M438.432 159.672C439.836 159.672 440.974 160.812 440.974 162.212C440.974 163.612 439.836 164.752 438.432 164.752C437.029 164.752 435.891 163.612 435.891 162.212C435.891 160.812 437.029 159.672 438.432 159.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M482.917 159.672C484.32 159.672 485.458 160.812 485.458 162.212C485.458 163.612 484.32 164.752 482.917 164.752C481.513 164.752 480.375 163.612 480.375 162.212C480.375 160.812 481.513 159.672 482.917 159.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M358.37 159.672C359.773 159.672 360.912 160.812 360.912 162.212C360.912 163.612 359.773 164.752 358.37 164.752C356.967 164.752 355.828 163.612 355.828 162.212C355.828 160.812 356.967 159.672 358.37 159.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M402.846 159.672C404.25 159.672 405.388 160.812 405.388 162.212C405.388 163.612 404.25 164.752 402.846 164.752C401.443 164.752 400.305 163.612 400.305 162.212C400.305 160.812 401.443 159.672 402.846 159.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M447.331 159.672C448.734 159.672 449.872 160.812 449.872 162.212C449.872 163.612 448.734 164.752 447.331 164.752C445.928 164.752 444.789 163.612 444.789 162.212C444.789 160.812 445.928 159.672 447.331 159.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M491.807 159.672C493.211 159.672 494.349 160.812 494.349 162.212C494.349 163.612 493.211 164.752 491.807 164.752C490.404 164.752 489.266 163.612 489.266 162.212C489.266 160.812 490.404 159.672 491.807 159.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M367.268 168.586C368.672 168.586 369.81 169.726 369.81 171.126C369.81 172.526 368.672 173.666 367.268 173.666C365.865 173.666 364.727 172.526 364.727 171.126C364.727 169.726 365.865 168.586 367.268 168.586Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M411.745 168.586C413.148 168.586 414.287 169.726 414.287 171.126C414.287 172.526 413.148 173.666 411.745 173.666C410.342 173.666 409.203 172.526 409.203 171.126C409.203 169.726 410.342 168.586 411.745 168.586Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M456.221 168.586C457.625 168.586 458.763 169.726 458.763 171.126C458.763 172.526 457.625 173.666 456.221 173.666C454.818 173.666 453.68 172.526 453.68 171.126C453.68 169.726 454.818 168.586 456.221 168.586Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M500.706 168.586C502.109 168.586 503.247 169.726 503.247 171.126C503.247 172.526 502.109 173.666 500.706 173.666C499.303 173.666 498.164 172.526 498.164 171.126C498.164 169.726 499.303 168.586 500.706 168.586Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M331.682 168.586C333.086 168.586 334.224 169.726 334.224 171.126C334.224 172.526 333.086 173.666 331.682 173.666C330.279 173.666 329.141 172.526 329.141 171.126C329.141 169.726 330.279 168.586 331.682 168.586Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M376.159 168.586C377.562 168.586 378.701 169.726 378.701 171.126C378.701 172.526 377.562 173.666 376.159 173.666C374.756 173.666 373.617 172.526 373.617 171.126C373.617 169.726 374.756 168.586 376.159 168.586Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M420.643 168.586C422.046 168.586 423.185 169.726 423.185 171.126C423.185 172.526 422.046 173.666 420.643 173.666C419.24 173.666 418.102 172.526 418.102 171.126C418.102 169.726 419.24 168.586 420.643 168.586Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M465.12 168.586C466.523 168.586 467.661 169.726 467.661 171.126C467.661 172.526 466.523 173.666 465.12 173.666C463.717 173.666 462.578 172.526 462.578 171.126C462.578 169.726 463.717 168.586 465.12 168.586Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M509.604 168.586C511.007 168.586 512.146 169.726 512.146 171.126C512.146 172.526 511.007 173.666 509.604 173.666C508.201 173.666 507.062 172.526 507.062 171.126C507.062 169.726 508.201 168.586 509.604 168.586Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M340.581 168.586C341.984 168.586 343.122 169.726 343.122 171.126C343.122 172.526 341.984 173.666 340.581 173.666C339.178 173.666 338.039 172.526 338.039 171.126C338.039 169.726 339.178 168.586 340.581 168.586Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M385.057 168.586C386.461 168.586 387.599 169.726 387.599 171.126C387.599 172.526 386.461 173.666 385.057 173.666C383.654 173.666 382.516 172.526 382.516 171.126C382.516 169.726 383.654 168.586 385.057 168.586Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M429.534 168.586C430.937 168.586 432.076 169.726 432.076 171.126C432.076 172.526 430.937 173.666 429.534 173.666C428.131 173.666 426.992 172.526 426.992 171.126C426.992 169.726 428.131 168.586 429.534 168.586Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M474.018 168.586C475.421 168.586 476.56 169.726 476.56 171.126C476.56 172.526 475.421 173.666 474.018 173.666C472.615 173.666 471.477 172.526 471.477 171.126C471.477 169.726 472.615 168.586 474.018 168.586Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M518.495 168.586C519.898 168.586 521.036 169.726 521.036 171.126C521.036 172.526 519.898 173.666 518.495 173.666C517.092 173.666 515.953 172.526 515.953 171.126C515.953 169.726 517.092 168.586 518.495 168.586Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M349.471 168.586C350.875 168.586 352.013 169.726 352.013 171.126C352.013 172.526 350.875 173.666 349.471 173.666C348.068 173.666 346.93 172.526 346.93 171.126C346.93 169.726 348.068 168.586 349.471 168.586Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M393.956 168.586C395.359 168.586 396.497 169.726 396.497 171.126C396.497 172.526 395.359 173.666 393.956 173.666C392.553 173.666 391.414 172.526 391.414 171.126C391.414 169.726 392.553 168.586 393.956 168.586Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M438.432 168.586C439.836 168.586 440.974 169.726 440.974 171.126C440.974 172.526 439.836 173.666 438.432 173.666C437.029 173.666 435.891 172.526 435.891 171.126C435.891 169.726 437.029 168.586 438.432 168.586Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M482.917 168.586C484.32 168.586 485.458 169.726 485.458 171.126C485.458 172.526 484.32 173.666 482.917 173.666C481.513 173.666 480.375 172.526 480.375 171.126C480.375 169.726 481.513 168.586 482.917 168.586Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M358.37 168.586C359.773 168.586 360.912 169.726 360.912 171.126C360.912 172.526 359.773 173.666 358.37 173.666C356.967 173.666 355.828 172.526 355.828 171.126C355.828 169.726 356.967 168.586 358.37 168.586Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M402.846 168.586C404.25 168.586 405.388 169.726 405.388 171.126C405.388 172.526 404.25 173.666 402.846 173.666C401.443 173.666 400.305 172.526 400.305 171.126C400.305 169.726 401.443 168.586 402.846 168.586Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M447.331 168.586C448.734 168.586 449.872 169.726 449.872 171.126C449.872 172.526 448.734 173.666 447.331 173.666C445.928 173.666 444.789 172.526 444.789 171.126C444.789 169.726 445.928 168.586 447.331 168.586Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M491.807 168.586C493.211 168.586 494.349 169.726 494.349 171.126C494.349 172.526 493.211 173.666 491.807 173.666C490.404 173.666 489.266 172.526 489.266 171.126C489.266 169.726 490.404 168.586 491.807 168.586Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M367.268 177.492C368.672 177.492 369.81 178.632 369.81 180.032C369.81 181.432 368.672 182.572 367.268 182.572C365.865 182.572 364.727 181.432 364.727 180.032C364.727 178.632 365.865 177.492 367.268 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M411.745 177.492C413.148 177.492 414.287 178.632 414.287 180.032C414.287 181.432 413.148 182.572 411.745 182.572C410.342 182.572 409.203 181.432 409.203 180.032C409.203 178.632 410.342 177.492 411.745 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M456.221 177.492C457.625 177.492 458.763 178.632 458.763 180.032C458.763 181.432 457.625 182.572 456.221 182.572C454.818 182.572 453.68 181.432 453.68 180.032C453.68 178.632 454.818 177.492 456.221 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M500.706 177.492C502.109 177.492 503.247 178.632 503.247 180.032C503.247 181.432 502.109 182.572 500.706 182.572C499.303 182.572 498.164 181.432 498.164 180.032C498.164 178.632 499.303 177.492 500.706 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M376.159 177.492C377.562 177.492 378.701 178.632 378.701 180.032C378.701 181.432 377.562 182.572 376.159 182.572C374.756 182.572 373.617 181.432 373.617 180.032C373.617 178.632 374.756 177.492 376.159 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M420.643 177.492C422.046 177.492 423.185 178.632 423.185 180.032C423.185 181.432 422.046 182.572 420.643 182.572C419.24 182.572 418.102 181.432 418.102 180.032C418.102 178.632 419.24 177.492 420.643 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M465.12 177.492C466.523 177.492 467.661 178.632 467.661 180.032C467.661 181.432 466.523 182.572 465.12 182.572C463.717 182.572 462.578 181.432 462.578 180.032C462.578 178.632 463.717 177.492 465.12 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M509.604 177.492C511.007 177.492 512.146 178.632 512.146 180.032C512.146 181.432 511.007 182.572 509.604 182.572C508.201 182.572 507.062 181.432 507.062 180.032C507.062 178.632 508.201 177.492 509.604 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M334.885 180.672C336.289 180.672 337.427 181.812 337.427 183.212C337.427 184.612 336.289 185.752 334.885 185.752C333.482 185.752 332.344 184.612 332.344 183.212C332.344 181.812 333.482 180.672 334.885 180.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M385.057 177.492C386.461 177.492 387.599 178.632 387.599 180.032C387.599 181.432 386.461 182.572 385.057 182.572C383.654 182.572 382.516 181.432 382.516 180.032C382.516 178.632 383.654 177.492 385.057 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M429.534 177.492C430.937 177.492 432.076 178.632 432.076 180.032C432.076 181.432 430.937 182.572 429.534 182.572C428.131 182.572 426.992 181.432 426.992 180.032C426.992 178.632 428.131 177.492 429.534 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M474.018 177.492C475.421 177.492 476.56 178.632 476.56 180.032C476.56 181.432 475.421 182.572 474.018 182.572C472.615 182.572 471.477 181.432 471.477 180.032C471.477 178.632 472.615 177.492 474.018 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M349.471 177.492C350.875 177.492 352.013 178.632 352.013 180.032C352.013 181.432 350.875 182.572 349.471 182.572C348.068 182.572 346.93 181.432 346.93 180.032C346.93 178.632 348.068 177.492 349.471 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M393.956 177.492C395.359 177.492 396.497 178.632 396.497 180.032C396.497 181.432 395.359 182.572 393.956 182.572C392.553 182.572 391.414 181.432 391.414 180.032C391.414 178.632 392.553 177.492 393.956 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M438.432 177.492C439.836 177.492 440.974 178.632 440.974 180.032C440.974 181.432 439.836 182.572 438.432 182.572C437.029 182.572 435.891 181.432 435.891 180.032C435.891 178.632 437.029 177.492 438.432 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M482.917 177.492C484.32 177.492 485.458 178.632 485.458 180.032C485.458 181.432 484.32 182.572 482.917 182.572C481.513 182.572 480.375 181.432 480.375 180.032C480.375 178.632 481.513 177.492 482.917 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M358.37 177.492C359.773 177.492 360.912 178.632 360.912 180.032C360.912 181.432 359.773 182.572 358.37 182.572C356.967 182.572 355.828 181.432 355.828 180.032C355.828 178.632 356.967 177.492 358.37 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M402.846 177.492C404.25 177.492 405.388 178.632 405.388 180.032C405.388 181.432 404.25 182.572 402.846 182.572C401.443 182.572 400.305 181.432 400.305 180.032C400.305 178.632 401.443 177.492 402.846 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M447.331 177.492C448.734 177.492 449.872 178.632 449.872 180.032C449.872 181.432 448.734 182.572 447.331 182.572C445.928 182.572 444.789 181.432 444.789 180.032C444.789 178.632 445.928 177.492 447.331 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M491.807 177.492C493.211 177.492 494.349 178.632 494.349 180.032C494.349 181.432 493.211 182.572 491.807 182.572C490.404 182.572 489.266 181.432 489.266 180.032C489.266 178.632 490.404 177.492 491.807 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M367.268 186.398C368.672 186.398 369.81 187.539 369.81 188.939C369.81 190.339 368.672 191.479 367.268 191.479C365.865 191.479 364.727 190.339 364.727 188.939C364.727 187.539 365.865 186.398 367.268 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M411.745 186.398C413.148 186.398 414.287 187.539 414.287 188.939C414.287 190.339 413.148 191.479 411.745 191.479C410.342 191.479 409.203 190.339 409.203 188.939C409.203 187.539 410.342 186.398 411.745 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M456.221 186.398C457.625 186.398 458.763 187.539 458.763 188.939C458.763 190.339 457.625 191.479 456.221 191.479C454.818 191.479 453.68 190.339 453.68 188.939C453.68 187.539 454.818 186.398 456.221 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M376.159 186.398C377.562 186.398 378.701 187.539 378.701 188.939C378.701 190.339 377.562 191.479 376.159 191.479C374.756 191.479 373.617 190.339 373.617 188.939C373.617 187.539 374.756 186.398 376.159 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M420.643 186.398C422.046 186.398 423.185 187.539 423.185 188.939C423.185 190.339 422.046 191.479 420.643 191.479C419.24 191.479 418.102 190.339 418.102 188.939C418.102 187.539 419.24 186.398 420.643 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M465.12 186.398C466.523 186.398 467.661 187.539 467.661 188.939C467.661 190.339 466.523 191.479 465.12 191.479C463.717 191.479 462.578 190.339 462.578 188.939C462.578 187.539 463.717 186.398 465.12 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M385.057 186.398C386.461 186.398 387.599 187.539 387.599 188.939C387.599 190.339 386.461 191.479 385.057 191.479C383.654 191.479 382.516 190.339 382.516 188.939C382.516 187.539 383.654 186.398 385.057 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M429.534 186.398C430.937 186.398 432.076 187.539 432.076 188.939C432.076 190.339 430.937 191.479 429.534 191.479C428.131 191.479 426.992 190.339 426.992 188.939C426.992 187.539 428.131 186.398 429.534 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M474.018 186.398C475.421 186.398 476.56 187.539 476.56 188.939C476.56 190.339 475.421 191.479 474.018 191.479C472.615 191.479 471.477 190.339 471.477 188.939C471.477 187.539 472.615 186.398 474.018 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M349.471 186.398C350.875 186.398 352.013 187.539 352.013 188.939C352.013 190.339 350.875 191.479 349.471 191.479C348.068 191.479 346.93 190.339 346.93 188.939C346.93 187.539 348.068 186.398 349.471 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M393.956 186.398C395.359 186.398 396.497 187.539 396.497 188.939C396.497 190.339 395.359 191.479 393.956 191.479C392.553 191.479 391.414 190.339 391.414 188.939C391.414 187.539 392.553 186.398 393.956 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M438.432 186.398C439.836 186.398 440.974 187.539 440.974 188.939C440.974 190.339 439.836 191.479 438.432 191.479C437.029 191.479 435.891 190.339 435.891 188.939C435.891 187.539 437.029 186.398 438.432 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M482.917 186.398C484.32 186.398 485.458 187.539 485.458 188.939C485.458 190.339 484.32 191.479 482.917 191.479C481.513 191.479 480.375 190.339 480.375 188.939C480.375 187.539 481.513 186.398 482.917 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M358.37 186.398C359.773 186.398 360.912 187.539 360.912 188.939C360.912 190.339 359.773 191.479 358.37 191.479C356.967 191.479 355.828 190.339 355.828 188.939C355.828 187.539 356.967 186.398 358.37 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M402.846 186.398C404.25 186.398 405.388 187.539 405.388 188.939C405.388 190.339 404.25 191.479 402.846 191.479C401.443 191.479 400.305 190.339 400.305 188.939C400.305 187.539 401.443 186.398 402.846 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M447.331 186.398C448.734 186.398 449.872 187.539 449.872 188.939C449.872 190.339 448.734 191.479 447.331 191.479C445.928 191.479 444.789 190.339 444.789 188.939C444.789 187.539 445.928 186.398 447.331 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M491.807 186.398C493.211 186.398 494.349 187.539 494.349 188.939C494.349 190.339 493.211 191.479 491.807 191.479C490.404 191.479 489.266 190.339 489.266 188.939C489.266 187.539 490.404 186.398 491.807 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M367.268 195.312C368.672 195.312 369.81 196.454 369.81 197.854C369.81 199.254 368.672 200.394 367.268 200.394C365.865 200.394 364.727 199.254 364.727 197.854C364.727 196.454 365.865 195.312 367.268 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M411.745 195.312C413.148 195.312 414.287 196.454 414.287 197.854C414.287 199.254 413.148 200.394 411.745 200.394C410.342 200.394 409.203 199.254 409.203 197.854C409.203 196.454 410.342 195.312 411.745 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M456.221 195.312C457.625 195.312 458.763 196.454 458.763 197.854C458.763 199.254 457.625 200.394 456.221 200.394C454.818 200.394 453.68 199.254 453.68 197.854C453.68 196.454 454.818 195.312 456.221 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M376.159 195.312C377.562 195.312 378.701 196.454 378.701 197.854C378.701 199.254 377.562 200.394 376.159 200.394C374.756 200.394 373.617 199.254 373.617 197.854C373.617 196.454 374.756 195.312 376.159 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M420.643 195.312C422.046 195.312 423.185 196.454 423.185 197.854C423.185 199.254 422.046 200.394 420.643 200.394C419.24 200.394 418.102 199.254 418.102 197.854C418.102 196.454 419.24 195.312 420.643 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M465.12 195.312C466.523 195.312 467.661 196.454 467.661 197.854C467.661 199.254 466.523 200.394 465.12 200.394C463.717 200.394 462.578 199.254 462.578 197.854C462.578 196.454 463.717 195.312 465.12 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M385.057 195.312C386.461 195.312 387.599 196.454 387.599 197.854C387.599 199.254 386.461 200.394 385.057 200.394C383.654 200.394 382.516 199.254 382.516 197.854C382.516 196.454 383.654 195.312 385.057 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M429.534 195.312C430.937 195.312 432.076 196.454 432.076 197.854C432.076 199.254 430.937 200.394 429.534 200.394C428.131 200.394 426.992 199.254 426.992 197.854C426.992 196.454 428.131 195.312 429.534 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M474.018 195.312C475.421 195.312 476.56 196.454 476.56 197.854C476.56 199.254 475.421 200.394 474.018 200.394C472.615 200.394 471.477 199.254 471.477 197.854C471.477 196.454 472.615 195.312 474.018 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M349.471 195.312C350.875 195.312 352.013 196.454 352.013 197.854C352.013 199.254 350.875 200.394 349.471 200.394C348.068 200.394 346.93 199.254 346.93 197.854C346.93 196.454 348.068 195.312 349.471 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M393.956 195.312C395.359 195.312 396.497 196.454 396.497 197.854C396.497 199.254 395.359 200.394 393.956 200.394C392.553 200.394 391.414 199.254 391.414 197.854C391.414 196.454 392.553 195.312 393.956 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M438.432 195.312C439.836 195.312 440.974 196.454 440.974 197.854C440.974 199.254 439.836 200.394 438.432 200.394C437.029 200.394 435.891 199.254 435.891 197.854C435.891 196.454 437.029 195.312 438.432 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M482.917 195.312C484.32 195.312 485.458 196.454 485.458 197.854C485.458 199.254 484.32 200.394 482.917 200.394C481.513 200.394 480.375 199.254 480.375 197.854C480.375 196.454 481.513 195.312 482.917 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M358.37 195.312C359.773 195.312 360.912 196.454 360.912 197.854C360.912 199.254 359.773 200.394 358.37 200.394C356.967 200.394 355.828 199.254 355.828 197.854C355.828 196.454 356.967 195.312 358.37 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M402.846 195.312C404.25 195.312 405.388 196.454 405.388 197.854C405.388 199.254 404.25 200.394 402.846 200.394C401.443 200.394 400.305 199.254 400.305 197.854C400.305 196.454 401.443 195.312 402.846 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M447.331 195.312C448.734 195.312 449.872 196.454 449.872 197.854C449.872 199.254 448.734 200.394 447.331 200.394C445.928 200.394 444.789 199.254 444.789 197.854C444.789 196.454 445.928 195.312 447.331 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M491.807 195.312C493.211 195.312 494.349 196.454 494.349 197.854C494.349 199.254 493.211 200.394 491.807 200.394C490.404 200.394 489.266 199.254 489.266 197.854C489.266 196.454 490.404 195.312 491.807 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M367.268 204.219C368.672 204.219 369.81 205.359 369.81 206.759C369.81 208.159 368.672 209.299 367.268 209.299C365.865 209.299 364.727 208.159 364.727 206.759C364.727 205.359 365.865 204.219 367.268 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M411.745 204.219C413.148 204.219 414.287 205.359 414.287 206.759C414.287 208.159 413.148 209.299 411.745 209.299C410.342 209.299 409.203 208.159 409.203 206.759C409.203 205.359 410.342 204.219 411.745 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M456.221 204.219C457.625 204.219 458.763 205.359 458.763 206.759C458.763 208.159 457.625 209.299 456.221 209.299C454.818 209.299 453.68 208.159 453.68 206.759C453.68 205.359 454.818 204.219 456.221 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M376.159 204.219C377.562 204.219 378.701 205.359 378.701 206.759C378.701 208.159 377.562 209.299 376.159 209.299C374.756 209.299 373.617 208.159 373.617 206.759C373.617 205.359 374.756 204.219 376.159 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M420.643 204.219C422.046 204.219 423.185 205.359 423.185 206.759C423.185 208.159 422.046 209.299 420.643 209.299C419.24 209.299 418.102 208.159 418.102 206.759C418.102 205.359 419.24 204.219 420.643 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M465.12 204.219C466.523 204.219 467.661 205.359 467.661 206.759C467.661 208.159 466.523 209.299 465.12 209.299C463.717 209.299 462.578 208.159 462.578 206.759C462.578 205.359 463.717 204.219 465.12 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M385.057 204.219C386.461 204.219 387.599 205.359 387.599 206.759C387.599 208.159 386.461 209.299 385.057 209.299C383.654 209.299 382.516 208.159 382.516 206.759C382.516 205.359 383.654 204.219 385.057 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M429.534 204.219C430.937 204.219 432.076 205.359 432.076 206.759C432.076 208.159 430.937 209.299 429.534 209.299C428.131 209.299 426.992 208.159 426.992 206.759C426.992 205.359 428.131 204.219 429.534 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M474.018 204.219C475.421 204.219 476.56 205.359 476.56 206.759C476.56 208.159 475.421 209.299 474.018 209.299C472.615 209.299 471.477 208.159 471.477 206.759C471.477 205.359 472.615 204.219 474.018 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M350.135 204.219C351.539 204.219 352.677 205.359 352.677 206.759C352.677 208.159 351.539 209.299 350.135 209.299C348.732 209.299 347.594 208.159 347.594 206.759C347.594 205.359 348.732 204.219 350.135 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M393.956 204.219C395.359 204.219 396.497 205.359 396.497 206.759C396.497 208.159 395.359 209.299 393.956 209.299C392.553 209.299 391.414 208.159 391.414 206.759C391.414 205.359 392.553 204.219 393.956 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M438.432 204.219C439.836 204.219 440.974 205.359 440.974 206.759C440.974 208.159 439.836 209.299 438.432 209.299C437.029 209.299 435.891 208.159 435.891 206.759C435.891 205.359 437.029 204.219 438.432 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M482.917 204.219C484.32 204.219 485.458 205.359 485.458 206.759C485.458 208.159 484.32 209.299 482.917 209.299C481.513 209.299 480.375 208.159 480.375 206.759C480.375 205.359 481.513 204.219 482.917 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M358.37 204.219C359.773 204.219 360.912 205.359 360.912 206.759C360.912 208.159 359.773 209.299 358.37 209.299C356.967 209.299 355.828 208.159 355.828 206.759C355.828 205.359 356.967 204.219 358.37 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M402.846 204.219C404.25 204.219 405.388 205.359 405.388 206.759C405.388 208.159 404.25 209.299 402.846 209.299C401.443 209.299 400.305 208.159 400.305 206.759C400.305 205.359 401.443 204.219 402.846 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M447.331 204.219C448.734 204.219 449.872 205.359 449.872 206.759C449.872 208.159 448.734 209.299 447.331 209.299C445.928 209.299 444.789 208.159 444.789 206.759C444.789 205.359 445.928 204.219 447.331 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M491.807 204.219C493.211 204.219 494.349 205.359 494.349 206.759C494.349 208.159 493.211 209.299 491.807 209.299C490.404 209.299 489.266 208.159 489.266 206.759C489.266 205.359 490.404 204.219 491.807 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M367.268 213.125C368.672 213.125 369.81 214.265 369.81 215.665C369.81 217.065 368.672 218.205 367.268 218.205C365.865 218.205 364.727 217.065 364.727 215.665C364.727 214.265 365.865 213.125 367.268 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M411.745 213.125C413.148 213.125 414.287 214.265 414.287 215.665C414.287 217.065 413.148 218.205 411.745 218.205C410.342 218.205 409.203 217.065 409.203 215.665C409.203 214.265 410.342 213.125 411.745 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M456.221 213.125C457.625 213.125 458.763 214.265 458.763 215.665C458.763 217.065 457.625 218.205 456.221 218.205C454.818 218.205 453.68 217.065 453.68 215.665C453.68 214.265 454.818 213.125 456.221 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M376.159 213.125C377.562 213.125 378.701 214.265 378.701 215.665C378.701 217.065 377.562 218.205 376.159 218.205C374.756 218.205 373.617 217.065 373.617 215.665C373.617 214.265 374.756 213.125 376.159 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M420.643 213.125C422.046 213.125 423.185 214.265 423.185 215.665C423.185 217.065 422.046 218.205 420.643 218.205C419.24 218.205 418.102 217.065 418.102 215.665C418.102 214.265 419.24 213.125 420.643 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M465.12 213.125C466.523 213.125 467.661 214.265 467.661 215.665C467.661 217.065 466.523 218.205 465.12 218.205C463.717 218.205 462.578 217.065 462.578 215.665C462.578 214.265 463.717 213.125 465.12 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M385.057 213.125C386.461 213.125 387.599 214.265 387.599 215.665C387.599 217.065 386.461 218.205 385.057 218.205C383.654 218.205 382.516 217.065 382.516 215.665C382.516 214.265 383.654 213.125 385.057 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M429.534 213.125C430.937 213.125 432.076 214.265 432.076 215.665C432.076 217.065 430.937 218.205 429.534 218.205C428.131 218.205 426.992 217.065 426.992 215.665C426.992 214.265 428.131 213.125 429.534 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M474.018 213.125C475.421 213.125 476.56 214.265 476.56 215.665C476.56 217.065 475.421 218.205 474.018 218.205C472.615 218.205 471.477 217.065 471.477 215.665C471.477 214.265 472.615 213.125 474.018 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M393.956 213.125C395.359 213.125 396.497 214.265 396.497 215.665C396.497 217.065 395.359 218.205 393.956 218.205C392.553 218.205 391.414 217.065 391.414 215.665C391.414 214.265 392.553 213.125 393.956 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M438.432 213.125C439.836 213.125 440.974 214.265 440.974 215.665C440.974 217.065 439.836 218.205 438.432 218.205C437.029 218.205 435.891 217.065 435.891 215.665C435.891 214.265 437.029 213.125 438.432 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M482.917 213.125C484.32 213.125 485.458 214.265 485.458 215.665C485.458 217.065 484.32 218.205 482.917 218.205C481.513 218.205 480.375 217.065 480.375 215.665C480.375 214.265 481.513 213.125 482.917 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M358.37 213.125C359.773 213.125 360.912 214.265 360.912 215.665C360.912 217.065 359.773 218.205 358.37 218.205C356.967 218.205 355.828 217.065 355.828 215.665C355.828 214.265 356.967 213.125 358.37 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M402.846 213.125C404.25 213.125 405.388 214.265 405.388 215.665C405.388 217.065 404.25 218.205 402.846 218.205C401.443 218.205 400.305 217.065 400.305 215.665C400.305 214.265 401.443 213.125 402.846 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M447.331 213.125C448.734 213.125 449.872 214.265 449.872 215.665C449.872 217.065 448.734 218.205 447.331 218.205C445.928 218.205 444.789 217.065 444.789 215.665C444.789 214.265 445.928 213.125 447.331 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M491.807 213.125C493.211 213.125 494.349 214.265 494.349 215.665C494.349 217.065 493.211 218.205 491.807 218.205C490.404 218.205 489.266 217.065 489.266 215.665C489.266 214.265 490.404 213.125 491.807 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M367.268 222.039C368.672 222.039 369.81 223.179 369.81 224.579C369.81 225.979 368.672 227.119 367.268 227.119C365.865 227.119 364.727 225.979 364.727 224.579C364.727 223.179 365.865 222.039 367.268 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M411.745 222.039C413.148 222.039 414.287 223.179 414.287 224.579C414.287 225.979 413.148 227.119 411.745 227.119C410.342 227.119 409.203 225.979 409.203 224.579C409.203 223.179 410.342 222.039 411.745 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M456.221 222.039C457.625 222.039 458.763 223.179 458.763 224.579C458.763 225.979 457.625 227.119 456.221 227.119C454.818 227.119 453.68 225.979 453.68 224.579C453.68 223.179 454.818 222.039 456.221 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M376.159 222.039C377.562 222.039 378.701 223.179 378.701 224.579C378.701 225.979 377.562 227.119 376.159 227.119C374.756 227.119 373.617 225.979 373.617 224.579C373.617 223.179 374.756 222.039 376.159 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M420.643 222.039C422.046 222.039 423.185 223.179 423.185 224.579C423.185 225.979 422.046 227.119 420.643 227.119C419.24 227.119 418.102 225.979 418.102 224.579C418.102 223.179 419.24 222.039 420.643 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M465.12 222.039C466.523 222.039 467.661 223.179 467.661 224.579C467.661 225.979 466.523 227.119 465.12 227.119C463.717 227.119 462.578 225.979 462.578 224.579C462.578 223.179 463.717 222.039 465.12 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M385.057 222.039C386.461 222.039 387.599 223.179 387.599 224.579C387.599 225.979 386.461 227.119 385.057 227.119C383.654 227.119 382.516 225.979 382.516 224.579C382.516 223.179 383.654 222.039 385.057 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M429.534 222.039C430.937 222.039 432.076 223.179 432.076 224.579C432.076 225.979 430.937 227.119 429.534 227.119C428.131 227.119 426.992 225.979 426.992 224.579C426.992 223.179 428.131 222.039 429.534 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M474.018 222.039C475.421 222.039 476.56 223.179 476.56 224.579C476.56 225.979 475.421 227.119 474.018 227.119C472.615 227.119 471.477 225.979 471.477 224.579C471.477 223.179 472.615 222.039 474.018 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M393.956 222.039C395.359 222.039 396.497 223.179 396.497 224.579C396.497 225.979 395.359 227.119 393.956 227.119C392.553 227.119 391.414 225.979 391.414 224.579C391.414 223.179 392.553 222.039 393.956 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M438.432 222.039C439.836 222.039 440.974 223.179 440.974 224.579C440.974 225.979 439.836 227.119 438.432 227.119C437.029 227.119 435.891 225.979 435.891 224.579C435.891 223.179 437.029 222.039 438.432 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M482.917 222.039C484.32 222.039 485.458 223.179 485.458 224.579C485.458 225.979 484.32 227.119 482.917 227.119C481.513 227.119 480.375 225.979 480.375 224.579C480.375 223.179 481.513 222.039 482.917 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M358.37 222.039C359.773 222.039 360.912 223.179 360.912 224.579C360.912 225.979 359.773 227.119 358.37 227.119C356.967 227.119 355.828 225.979 355.828 224.579C355.828 223.179 356.967 222.039 358.37 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M402.846 222.039C404.25 222.039 405.388 223.179 405.388 224.579C405.388 225.979 404.25 227.119 402.846 227.119C401.443 227.119 400.305 225.979 400.305 224.579C400.305 223.179 401.443 222.039 402.846 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M447.331 222.039C448.734 222.039 449.872 223.179 449.872 224.579C449.872 225.979 448.734 227.119 447.331 227.119C445.928 227.119 444.789 225.979 444.789 224.579C444.789 223.179 445.928 222.039 447.331 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M491.807 222.039C493.211 222.039 494.349 223.179 494.349 224.579C494.349 225.979 493.211 227.119 491.807 227.119C490.404 227.119 489.266 225.979 489.266 224.579C489.266 223.179 490.404 222.039 491.807 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M411.745 230.945C413.148 230.945 414.287 232.085 414.287 233.485C414.287 234.885 413.148 236.026 411.745 236.026C410.342 236.026 409.203 234.885 409.203 233.485C409.203 232.085 410.342 230.945 411.745 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M456.221 230.945C457.625 230.945 458.763 232.085 458.763 233.485C458.763 234.885 457.625 236.026 456.221 236.026C454.818 236.026 453.68 234.885 453.68 233.485C453.68 232.085 454.818 230.945 456.221 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M420.643 230.945C422.046 230.945 423.185 232.085 423.185 233.485C423.185 234.885 422.046 236.026 420.643 236.026C419.24 236.026 418.102 234.885 418.102 233.485C418.102 232.085 419.24 230.945 420.643 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M465.12 230.945C466.523 230.945 467.661 232.085 467.661 233.485C467.661 234.885 466.523 236.026 465.12 236.026C463.717 236.026 462.578 234.885 462.578 233.485C462.578 232.085 463.717 230.945 465.12 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M429.534 230.945C430.937 230.945 432.076 232.085 432.076 233.485C432.076 234.885 430.937 236.026 429.534 236.026C428.131 236.026 426.992 234.885 426.992 233.485C426.992 232.085 428.131 230.945 429.534 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M474.018 230.945C475.421 230.945 476.56 232.085 476.56 233.485C476.56 234.885 475.421 236.026 474.018 236.026C472.615 236.026 471.477 234.885 471.477 233.485C471.477 232.085 472.615 230.945 474.018 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M393.956 230.945C395.359 230.945 396.497 232.085 396.497 233.485C396.497 234.885 395.359 236.026 393.956 236.026C392.553 236.026 391.414 234.885 391.414 233.485C391.414 232.085 392.553 230.945 393.956 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M438.432 230.945C439.836 230.945 440.974 232.085 440.974 233.485C440.974 234.885 439.836 236.026 438.432 236.026C437.029 236.026 435.891 234.885 435.891 233.485C435.891 232.085 437.029 230.945 438.432 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M482.917 230.945C484.32 230.945 485.458 232.085 485.458 233.485C485.458 234.885 484.32 236.026 482.917 236.026C481.513 236.026 480.375 234.885 480.375 233.485C480.375 232.085 481.513 230.945 482.917 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M402.846 230.945C404.25 230.945 405.388 232.085 405.388 233.485C405.388 234.885 404.25 236.026 402.846 236.026C401.443 236.026 400.305 234.885 400.305 233.485C400.305 232.085 401.443 230.945 402.846 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M447.331 230.945C448.734 230.945 449.872 232.085 449.872 233.485C449.872 234.885 448.734 236.026 447.331 236.026C445.928 236.026 444.789 234.885 444.789 233.485C444.789 232.085 445.928 230.945 447.331 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M456.221 239.852C457.625 239.852 458.763 240.992 458.763 242.392C458.763 243.792 457.625 244.932 456.221 244.932C454.818 244.932 453.68 243.792 453.68 242.392C453.68 240.992 454.818 239.852 456.221 239.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M465.12 239.852C466.523 239.852 467.661 240.992 467.661 242.392C467.661 243.792 466.523 244.932 465.12 244.932C463.717 244.932 462.578 243.792 462.578 242.392C462.578 240.992 463.717 239.852 465.12 239.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M431.589 239.328C432.992 239.328 434.13 240.468 434.13 241.868C434.13 243.268 432.992 244.408 431.589 244.408C430.185 244.408 429.047 243.268 429.047 241.868C429.047 240.468 430.185 239.328 431.589 239.328Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M474.018 239.852C475.421 239.852 476.56 240.992 476.56 242.392C476.56 243.792 475.421 244.932 474.018 244.932C472.615 244.932 471.477 243.792 471.477 242.392C471.477 240.992 472.615 239.852 474.018 239.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M387.799 240.312C389.203 240.312 390.341 241.454 390.341 242.854C390.341 244.254 389.203 245.394 387.799 245.394C386.396 245.394 385.258 244.254 385.258 242.854C385.258 241.454 386.396 240.312 387.799 240.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M482.917 239.852C484.32 239.852 485.458 240.992 485.458 242.392C485.458 243.792 484.32 244.932 482.917 244.932C481.513 244.932 480.375 243.792 480.375 242.392C480.375 240.992 481.513 239.852 482.917 239.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M491.807 239.852C493.211 239.852 494.349 240.992 494.349 242.392C494.349 243.792 493.211 244.932 491.807 244.932C490.404 244.932 489.266 243.792 489.266 242.392C489.266 240.992 490.404 239.852 491.807 239.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M456.221 248.758C457.625 248.758 458.763 249.898 458.763 251.298C458.763 252.698 457.625 253.838 456.221 253.838C454.818 253.838 453.68 252.698 453.68 251.298C453.68 249.898 454.818 248.758 456.221 248.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M465.12 248.758C466.523 248.758 467.661 249.898 467.661 251.298C467.661 252.698 466.523 253.838 465.12 253.838C463.717 253.838 462.578 252.698 462.578 251.298C462.578 249.898 463.717 248.758 465.12 248.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M486.909 251.812C488.312 251.812 489.451 252.954 489.451 254.354C489.451 255.754 488.312 256.894 486.909 256.894C485.506 256.894 484.367 255.754 484.367 254.354C484.367 252.954 485.506 251.812 486.909 251.812Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M452.55 257.234C453.953 257.234 455.091 258.375 455.091 259.775C455.091 261.175 453.953 262.315 452.55 262.315C451.146 262.315 450.008 261.175 450.008 259.775C450.008 258.375 451.146 257.234 452.55 257.234Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
      </g>
      <g id="sumatra" :class="[
        'group cursor-pointer transition-colors hover:fill-secondary',
        activeRegion === 'sumatra' ? 'fill-secondary' : 'fill-[#B8B7B7]'
      ]" @mouseenter="handleClick($event, 'sumatra')" @click="handleClick($event, 'sumatra')">
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M251.62 195.312C253.023 195.312 254.161 196.454 254.161 197.854C254.161 199.254 253.023 200.394 251.62 200.394C250.217 200.394 249.078 199.254 249.078 197.854C249.078 196.454 250.217 195.312 251.62 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M251.62 204.219C253.023 204.219 254.161 205.359 254.161 206.759C254.161 208.159 253.023 209.299 251.62 209.299C250.217 209.299 249.078 208.159 249.078 206.759C249.078 205.359 250.217 204.219 251.62 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M251.62 213.125C253.023 213.125 254.161 214.265 254.161 215.665C254.161 217.065 253.023 218.205 251.62 218.205C250.217 218.205 249.078 217.065 249.078 215.665C249.078 214.265 250.217 213.125 251.62 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M260.518 213.125C261.921 213.125 263.06 214.265 263.06 215.665C263.06 217.065 261.921 218.205 260.518 218.205C259.115 218.205 257.977 217.065 257.977 215.665C257.977 214.265 259.115 213.125 260.518 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M260.518 222.039C261.921 222.039 263.06 223.179 263.06 224.579C263.06 225.979 261.921 227.119 260.518 227.119C259.115 227.119 257.977 225.979 257.977 224.579C257.977 223.179 259.115 222.039 260.518 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M269.089 217.727C270.492 217.727 271.63 218.867 271.63 220.267C271.63 221.667 270.492 222.807 269.089 222.807C267.685 222.807 266.547 221.667 266.547 220.267C266.547 218.867 267.685 217.727 269.089 217.727Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M251.62 230.945C253.023 230.945 254.161 232.085 254.161 233.485C254.161 234.885 253.023 236.026 251.62 236.026C250.217 236.026 249.078 234.885 249.078 233.485C249.078 232.085 250.217 230.945 251.62 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M263.065 228.617C264.468 228.617 265.607 229.757 265.607 231.157C265.607 232.557 264.468 233.697 263.065 233.697C261.662 233.697 260.523 232.557 260.523 231.157C260.523 229.757 261.662 228.617 263.065 228.617Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M272.393 228.297C273.796 228.297 274.935 229.437 274.935 230.837C274.935 232.237 273.796 233.377 272.393 233.377C270.99 233.377 269.852 232.237 269.852 230.837C269.852 229.437 270.99 228.297 272.393 228.297Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M11.4401 8.21875C12.8434 8.21875 13.9818 9.35889 13.9818 10.7589C13.9818 12.1589 12.8434 13.299 11.4401 13.299C10.0369 13.299 8.89844 12.1589 8.89844 10.7589C8.89844 9.35889 10.0369 8.21875 11.4401 8.21875Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M8.15106 0C9.55428 0 10.6928 1.14014 10.6928 2.54013C10.6928 3.94012 9.55428 5.08027 8.15106 5.08027C6.74783 5.08027 5.60938 3.94012 5.60938 2.54013C5.60938 1.14014 6.74783 0 8.15106 0Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M2.54169 8.21875C3.94492 8.21875 5.08339 9.35889 5.08339 10.7589C5.08339 12.1589 3.94492 13.299 2.54169 13.299C1.13847 13.299 0 12.1642 0 10.7589C0 9.35359 1.13847 8.21875 2.54169 8.21875Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M11.4401 17.125C12.8434 17.125 13.9818 18.2651 13.9818 19.6651C13.9818 21.0651 12.8434 22.2053 11.4401 22.2053C10.0369 22.2053 8.89844 21.0651 8.89844 19.6651C8.89844 18.2651 10.0369 17.125 11.4401 17.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M55.9167 17.125C57.3199 17.125 58.4584 18.2651 58.4584 19.6651C58.4584 21.0651 57.3199 22.2053 55.9167 22.2053C54.5135 22.2053 53.375 21.0651 53.375 19.6651C53.375 18.2651 54.5135 17.125 55.9167 17.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M20.3308 17.125C21.734 17.125 22.8724 18.2651 22.8724 19.6651C22.8724 21.0651 21.734 22.2053 20.3308 22.2053C18.9275 22.2053 17.7891 21.0651 17.7891 19.6651C17.7891 18.2651 18.9275 17.125 20.3308 17.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M29.2292 17.125C30.6324 17.125 31.7709 18.2651 31.7709 19.6651C31.7709 21.0651 30.6324 22.2053 29.2292 22.2053C27.826 22.2053 26.6875 21.0651 26.6875 19.6651C26.6875 18.2651 27.826 17.125 29.2292 17.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M38.1276 17.125C39.5309 17.125 40.6693 18.2651 40.6693 19.6651C40.6693 21.0651 39.5309 22.2053 38.1276 22.2053C36.7244 22.2053 35.5859 21.0651 35.5859 19.6651C35.5859 18.2651 36.7244 17.125 38.1276 17.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M47.0183 17.125C48.4215 17.125 49.5599 18.2651 49.5599 19.6651C49.5599 21.0651 48.4215 22.2053 47.0183 22.2053C45.615 22.2053 44.4766 21.0651 44.4766 19.6651C44.4766 18.2651 45.615 17.125 47.0183 17.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M11.4401 26.0391C12.8434 26.0391 13.9818 27.1792 13.9818 28.5792C13.9818 29.9792 12.8434 31.1193 11.4401 31.1193C10.0369 31.1193 8.89844 29.9792 8.89844 28.5792C8.89844 27.1792 10.0369 26.0391 11.4401 26.0391Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M55.9167 26.0391C57.3199 26.0391 58.4584 27.1792 58.4584 28.5792C58.4584 29.9792 57.3199 31.1193 55.9167 31.1193C54.5135 31.1193 53.375 29.9792 53.375 28.5792C53.375 27.1792 54.5135 26.0391 55.9167 26.0391Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M20.3308 26.0391C21.734 26.0391 22.8724 27.1792 22.8724 28.5792C22.8724 29.9792 21.734 31.1193 20.3308 31.1193C18.9275 31.1193 17.7891 29.9792 17.7891 28.5792C17.7891 27.1792 18.9275 26.0391 20.3308 26.0391Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M64.3464 26.0391C65.7496 26.0391 66.8881 27.1792 66.8881 28.5792C66.8881 29.9792 65.7496 31.1193 64.3464 31.1193C62.9432 31.1193 61.8047 29.9792 61.8047 28.5792C61.8047 27.1792 62.9432 26.0391 64.3464 26.0391Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M29.2292 26.0391C30.6324 26.0391 31.7709 27.1792 31.7709 28.5792C31.7709 29.9792 30.6324 31.1193 29.2292 31.1193C27.826 31.1193 26.6875 29.9792 26.6875 28.5792C26.6875 27.1792 27.826 26.0391 29.2292 26.0391Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M38.1276 26.0391C39.5309 26.0391 40.6693 27.1792 40.6693 28.5792C40.6693 29.9792 39.5309 31.1193 38.1276 31.1193C36.7244 31.1193 35.5859 29.9792 35.5859 28.5792C35.5859 27.1792 36.7244 26.0391 38.1276 26.0391Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M47.0183 26.0391C48.4215 26.0391 49.5599 27.1792 49.5599 28.5792C49.5599 29.9792 48.4215 31.1193 47.0183 31.1193C45.615 31.1193 44.4766 29.9792 44.4766 28.5792C44.4766 27.1792 45.615 26.0391 47.0183 26.0391Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M55.9167 34.9453C57.3199 34.9453 58.4584 36.0855 58.4584 37.4854C58.4584 38.8854 57.3199 40.0256 55.9167 40.0256C54.5135 40.0256 53.375 38.8854 53.375 37.4854C53.375 36.0855 54.5135 34.9453 55.9167 34.9453Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M20.3308 34.9453C21.734 34.9453 22.8724 36.0855 22.8724 37.4854C22.8724 38.8854 21.734 40.0256 20.3308 40.0256C18.9275 40.0256 17.7891 38.8854 17.7891 37.4854C17.7891 36.0855 18.9275 34.9453 20.3308 34.9453Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M64.8151 34.9453C66.2184 34.9453 67.3568 36.0855 67.3568 37.4854C67.3568 38.8854 66.2184 40.0256 64.8151 40.0256C63.4119 40.0256 62.2734 38.8854 62.2734 37.4854C62.2734 36.0855 63.4119 34.9453 64.8151 34.9453Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M29.2292 34.9453C30.6324 34.9453 31.7709 36.0855 31.7709 37.4854C31.7709 38.8854 30.6324 40.0256 29.2292 40.0256C27.826 40.0256 26.6875 38.8854 26.6875 37.4854C26.6875 36.0855 27.826 34.9453 29.2292 34.9453Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M38.1276 34.9453C39.5309 34.9453 40.6693 36.0855 40.6693 37.4854C40.6693 38.8854 39.5309 40.0256 38.1276 40.0256C36.7244 40.0256 35.5859 38.8854 35.5859 37.4854C35.5859 36.0855 36.7244 34.9453 38.1276 34.9453Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M47.0183 34.9453C48.4215 34.9453 49.5599 36.0855 49.5599 37.4854C49.5599 38.8854 48.4215 40.0256 47.0183 40.0256C45.615 40.0256 44.4766 38.8854 44.4766 37.4854C44.4766 36.0855 45.615 34.9453 47.0183 34.9453Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M55.9167 43.8594C57.3199 43.8594 58.4584 44.9995 58.4584 46.3995C58.4584 47.7995 57.3199 48.9396 55.9167 48.9396C54.5135 48.9396 53.375 47.7995 53.375 46.3995C53.375 44.9995 54.5135 43.8594 55.9167 43.8594Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M64.8151 43.8594C66.2184 43.8594 67.3568 44.9995 67.3568 46.3995C67.3568 47.7995 66.2184 48.9396 64.8151 48.9396C63.4119 48.9396 62.2734 47.7995 62.2734 46.3995C62.2734 44.9995 63.4119 43.8594 64.8151 43.8594Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M29.2292 43.8594C30.6324 43.8594 31.7709 44.9995 31.7709 46.3995C31.7709 47.7995 30.6324 48.9396 29.2292 48.9396C27.826 48.9396 26.6875 47.7995 26.6875 46.3995C26.6875 44.9995 27.826 43.8594 29.2292 43.8594Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M73.7058 43.8594C75.109 43.8594 76.2475 44.9995 76.2475 46.3995C76.2475 47.7995 75.109 48.9396 73.7058 48.9396C72.3025 48.9396 71.1641 47.7995 71.1641 46.3995C71.1641 44.9995 72.3025 43.8594 73.7058 43.8594Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M38.1276 43.8594C39.5309 43.8594 40.6693 44.9995 40.6693 46.3995C40.6693 47.7995 39.5309 48.9396 38.1276 48.9396C36.7244 48.9396 35.5859 47.7995 35.5859 46.3995C35.5859 44.9995 36.7244 43.8594 38.1276 43.8594Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M47.0183 43.8594C48.4215 43.8594 49.5599 44.9995 49.5599 46.3995C49.5599 47.7995 48.4215 48.9396 47.0183 48.9396C45.615 48.9396 44.4766 47.7995 44.4766 46.3995C44.4766 44.9995 45.615 43.8594 47.0183 43.8594Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M55.9167 52.7656C57.3199 52.7656 58.4584 53.9058 58.4584 55.3058C58.4584 56.7058 57.3199 57.8459 55.9167 57.8459C54.5135 57.8459 53.375 56.7058 53.375 55.3058C53.375 53.9058 54.5135 52.7656 55.9167 52.7656Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M64.8151 52.7656C66.2184 52.7656 67.3568 53.9058 67.3568 55.3058C67.3568 56.7058 66.2184 57.8459 64.8151 57.8459C63.4119 57.8459 62.2734 56.7058 62.2734 55.3058C62.2734 53.9058 63.4119 52.7656 64.8151 52.7656Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M73.7058 52.7656C75.109 52.7656 76.2475 53.9058 76.2475 55.3058C76.2475 56.7058 75.109 57.8459 73.7058 57.8459C72.3025 57.8459 71.1641 56.7058 71.1641 55.3058C71.1641 53.9058 72.3025 52.7656 73.7058 52.7656Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M82.6042 52.7656C84.0074 52.7656 85.1459 53.9058 85.1459 55.3058C85.1459 56.7058 84.0074 57.8459 82.6042 57.8459C81.201 57.8459 80.0625 56.7058 80.0625 55.3058C80.0625 53.9058 81.201 52.7656 82.6042 52.7656Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M47.0183 52.7656C48.4215 52.7656 49.5599 53.9058 49.5599 55.3058C49.5599 56.7058 48.4215 57.8459 47.0183 57.8459C45.615 57.8459 44.4766 56.7058 44.4766 55.3058C44.4766 53.9058 45.615 52.7656 47.0183 52.7656Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M55.9167 61.6719C57.3199 61.6719 58.4584 62.812 58.4584 64.212C58.4584 65.612 57.3199 66.7521 55.9167 66.7521C54.5135 66.7521 53.375 65.612 53.375 64.212C53.375 62.812 54.5135 61.6719 55.9167 61.6719Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M100.393 61.6719C101.796 61.6719 102.935 62.812 102.935 64.212C102.935 65.612 101.796 66.7521 100.393 66.7521C98.99 66.7521 97.8516 65.612 97.8516 64.212C97.8516 62.812 98.99 61.6719 100.393 61.6719Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M64.8151 61.6719C66.2184 61.6719 67.3568 62.812 67.3568 64.212C67.3568 65.612 66.2184 66.7521 64.8151 66.7521C63.4119 66.7521 62.2734 65.612 62.2734 64.212C62.2734 62.812 63.4119 61.6719 64.8151 61.6719Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M73.7058 61.6719C75.109 61.6719 76.2475 62.812 76.2475 64.212C76.2475 65.612 75.109 66.7521 73.7058 66.7521C72.3025 66.7521 71.1641 65.612 71.1641 64.212C71.1641 62.812 72.3025 61.6719 73.7058 61.6719Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M82.6042 61.6719C84.0074 61.6719 85.1459 62.812 85.1459 64.212C85.1459 65.612 84.0074 66.7521 82.6042 66.7521C81.201 66.7521 80.0625 65.612 80.0625 64.212C80.0625 62.812 81.201 61.6719 82.6042 61.6719Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M47.0183 61.6719C48.4215 61.6719 49.5599 62.812 49.5599 64.212C49.5599 65.612 48.4215 66.7521 47.0183 66.7521C45.615 66.7521 44.4766 65.612 44.4766 64.212C44.4766 62.812 45.615 61.6719 47.0183 61.6719Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M91.5026 61.6719C92.9059 61.6719 94.0443 62.812 94.0443 64.212C94.0443 65.612 92.9059 66.7521 91.5026 66.7521C90.0994 66.7521 88.9609 65.612 88.9609 64.212C88.9609 62.812 90.0994 61.6719 91.5026 61.6719Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M55.9167 70.5859C57.3199 70.5859 58.4584 71.7261 58.4584 73.1261C58.4584 74.5261 57.3199 75.6662 55.9167 75.6662C54.5135 75.6662 53.375 74.5261 53.375 73.1261C53.375 71.7261 54.5135 70.5859 55.9167 70.5859Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M100.393 70.5859C101.796 70.5859 102.935 71.7261 102.935 73.1261C102.935 74.5261 101.796 75.6662 100.393 75.6662C98.99 75.6662 97.8516 74.5261 97.8516 73.1261C97.8516 71.7261 98.99 70.5859 100.393 70.5859Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M15.862 74.4922C17.2652 74.4922 18.4037 75.6323 18.4037 77.0323C18.4037 78.4323 17.2652 79.5725 15.862 79.5725C14.4588 79.5725 13.3203 78.4323 13.3203 77.0323C13.3203 75.6323 14.4588 74.4922 15.862 74.4922Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M64.8151 70.5859C66.2184 70.5859 67.3568 71.7261 67.3568 73.1261C67.3568 74.5261 66.2184 75.6662 64.8151 75.6662C63.4119 75.6662 62.2734 74.5261 62.2734 73.1261C62.2734 71.7261 63.4119 70.5859 64.8151 70.5859Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M109.292 70.5859C110.695 70.5859 111.833 71.7261 111.833 73.1261C111.833 74.5261 110.695 75.6662 109.292 75.6662C107.888 75.6662 106.75 74.5261 106.75 73.1261C106.75 71.7261 107.888 70.5859 109.292 70.5859Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M73.7058 70.5859C75.109 70.5859 76.2475 71.7261 76.2475 73.1261C76.2475 74.5261 75.109 75.6662 73.7058 75.6662C72.3025 75.6662 71.1641 74.5261 71.1641 73.1261C71.1641 71.7261 72.3025 70.5859 73.7058 70.5859Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M82.6042 70.5859C84.0074 70.5859 85.1459 71.7261 85.1459 73.1261C85.1459 74.5261 84.0074 75.6662 82.6042 75.6662C81.201 75.6662 80.0625 74.5261 80.0625 73.1261C80.0625 71.7261 81.201 70.5859 82.6042 70.5859Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M91.5026 70.5859C92.9059 70.5859 94.0443 71.7261 94.0443 73.1261C94.0443 74.5261 92.9059 75.6662 91.5026 75.6662C90.0994 75.6662 88.9609 74.5261 88.9609 73.1261C88.9609 71.7261 90.0994 70.5859 91.5026 70.5859Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M100.393 79.4922C101.796 79.4922 102.935 80.6323 102.935 82.0323C102.935 83.4323 101.796 84.5725 100.393 84.5725C98.99 84.5725 97.8516 83.4323 97.8516 82.0323C97.8516 80.6323 98.99 79.4922 100.393 79.4922Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M21.4948 78.8906C22.898 78.8906 24.0365 80.0308 24.0365 81.4308C24.0365 82.8307 22.898 83.9709 21.4948 83.9709C20.0916 83.9709 18.9531 82.8307 18.9531 81.4308C18.9531 80.0308 20.0916 78.8906 21.4948 78.8906Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M64.8151 79.4922C66.2184 79.4922 67.3568 80.6323 67.3568 82.0323C67.3568 83.4323 66.2184 84.5725 64.8151 84.5725C63.4119 84.5725 62.2734 83.4323 62.2734 82.0323C62.2734 80.6323 63.4119 79.4922 64.8151 79.4922Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M109.292 79.4922C110.695 79.4922 111.833 80.6323 111.833 82.0323C111.833 83.4323 110.695 84.5725 109.292 84.5725C107.888 84.5725 106.75 83.4323 106.75 82.0323C106.75 80.6323 107.888 79.4922 109.292 79.4922Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M30.2214 85.9219C31.6246 85.9219 32.7631 87.062 32.7631 88.462C32.7631 89.862 31.6246 91.0021 30.2214 91.0021C28.8182 91.0021 27.6797 89.862 27.6797 88.462C27.6797 87.062 28.8182 85.9219 30.2214 85.9219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M73.7058 79.4922C75.109 79.4922 76.2475 80.6323 76.2475 82.0323C76.2475 83.4323 75.109 84.5725 73.7058 84.5725C72.3025 84.5725 71.1641 83.4323 71.1641 82.0323C71.1641 80.6323 72.3025 79.4922 73.7058 79.4922Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M118.19 79.4922C119.593 79.4922 120.732 80.6323 120.732 82.0323C120.732 83.4323 119.593 84.5725 118.19 84.5725C116.787 84.5725 115.648 83.4323 115.648 82.0323C115.648 80.6323 116.787 79.4922 118.19 79.4922Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M82.6042 79.4922C84.0074 79.4922 85.1459 80.6323 85.1459 82.0323C85.1459 83.4323 84.0074 84.5725 82.6042 84.5725C81.201 84.5725 80.0625 83.4323 80.0625 82.0323C80.0625 80.6323 81.201 79.4922 82.6042 79.4922Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M91.5026 79.4922C92.9059 79.4922 94.0443 80.6323 94.0443 82.0323C94.0443 83.4323 92.9059 84.5725 91.5026 84.5725C90.0994 84.5725 88.9609 83.4323 88.9609 82.0323C88.9609 80.6323 90.0994 79.4922 91.5026 79.4922Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M100.393 88.3984C101.796 88.3984 102.935 89.5386 102.935 90.9386C102.935 92.3386 101.796 93.4787 100.393 93.4787C98.99 93.4787 97.8516 92.3386 97.8516 90.9386C97.8516 89.5386 98.99 88.3984 100.393 88.3984Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M65.1823 88.0703C66.5855 88.0703 67.724 89.2105 67.724 90.6104C67.724 92.0104 66.5855 93.1506 65.1823 93.1506C63.7791 93.1506 62.6406 92.0104 62.6406 90.6104C62.6406 89.2105 63.7791 88.0703 65.1823 88.0703Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M109.292 88.3984C110.695 88.3984 111.833 89.5386 111.833 90.9386C111.833 92.3386 110.695 93.4787 109.292 93.4787C107.888 93.4787 106.75 92.3386 106.75 90.9386C106.75 89.5386 107.888 88.3984 109.292 88.3984Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M73.7058 88.3984C75.109 88.3984 76.2475 89.5386 76.2475 90.9386C76.2475 92.3386 75.109 93.4787 73.7058 93.4787C72.3025 93.4787 71.1641 92.3386 71.1641 90.9386C71.1641 89.5386 72.3025 88.3984 73.7058 88.3984Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M118.19 88.3984C119.593 88.3984 120.732 89.5386 120.732 90.9386C120.732 92.3386 119.593 93.4787 118.19 93.4787C116.787 93.4787 115.648 92.3386 115.648 90.9386C115.648 89.5386 116.787 88.3984 118.19 88.3984Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M82.6042 88.3984C84.0074 88.3984 85.1459 89.5386 85.1459 90.9386C85.1459 92.3386 84.0074 93.4787 82.6042 93.4787C81.201 93.4787 80.0625 92.3386 80.0625 90.9386C80.0625 89.5386 81.201 88.3984 82.6042 88.3984Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M91.5026 88.3984C92.9059 88.3984 94.0443 89.5386 94.0443 90.9386C94.0443 92.3386 92.9059 93.4787 91.5026 93.4787C90.0994 93.4787 88.9609 92.3386 88.9609 90.9386C88.9609 89.5386 90.0994 88.3984 91.5026 88.3984Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M136.01 88.6641C137.414 88.6641 138.552 89.8042 138.552 91.2042C138.552 92.6042 137.414 93.7443 136.01 93.7443C134.607 93.7443 133.469 92.6042 133.469 91.2042C133.469 89.8042 134.607 88.6641 136.01 88.6641Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M100.393 97.3125C101.796 97.3125 102.935 98.4526 102.935 99.8526C102.935 101.253 101.796 102.393 100.393 102.393C98.99 102.393 97.8516 101.253 97.8516 99.8526C97.8516 98.4526 98.99 97.3125 100.393 97.3125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M145.065 98.6562C146.468 98.6562 147.607 99.7965 147.607 101.196C147.607 102.596 146.468 103.737 145.065 103.737C143.662 103.737 142.523 102.596 142.523 101.196C142.523 99.7965 143.662 98.6562 145.065 98.6562Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M109.292 97.3125C110.695 97.3125 111.833 98.4526 111.833 99.8526C111.833 101.253 110.695 102.393 109.292 102.393C107.888 102.393 106.75 101.253 106.75 99.8526C106.75 98.4526 107.888 97.3125 109.292 97.3125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M153.776 97.3125C155.179 97.3125 156.318 98.4526 156.318 99.8526C156.318 101.253 155.179 102.393 153.776 102.393C152.373 102.393 151.234 101.253 151.234 99.8526C151.234 98.4526 152.373 97.3125 153.776 97.3125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M118.19 97.3125C119.593 97.3125 120.732 98.4526 120.732 99.8526C120.732 101.253 119.593 102.393 118.19 102.393C116.787 102.393 115.648 101.253 115.648 99.8526C115.648 98.4526 116.787 97.3125 118.19 97.3125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M82.6042 97.3125C84.0074 97.3125 85.1459 98.4526 85.1459 99.8526C85.1459 101.253 84.0074 102.393 82.6042 102.393C81.201 102.393 80.0625 101.253 80.0625 99.8526C80.0625 98.4526 81.201 97.3125 82.6042 97.3125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M127.081 97.3125C128.484 97.3125 129.622 98.4526 129.622 99.8526C129.622 101.253 128.484 102.393 127.081 102.393C125.678 102.393 124.539 101.253 124.539 99.8526C124.539 98.4526 125.678 97.3125 127.081 97.3125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M91.5026 97.3125C92.9059 97.3125 94.0443 98.4526 94.0443 99.8526C94.0443 101.253 92.9059 102.393 91.5026 102.393C90.0994 102.393 88.9609 101.253 88.9609 99.8526C88.9609 98.4526 90.0994 97.3125 91.5026 97.3125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M135.979 97.3125C137.382 97.3125 138.52 98.4526 138.52 99.8526C138.52 101.253 137.382 102.393 135.979 102.393C134.576 102.393 133.438 101.253 133.438 99.8526C133.438 98.4526 134.576 97.3125 135.979 97.3125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M100.393 106.219C101.796 106.219 102.935 107.359 102.935 108.759C102.935 110.159 101.796 111.299 100.393 111.299C98.99 111.299 97.8516 110.159 97.8516 108.759C97.8516 107.359 98.99 106.219 100.393 106.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M144.878 106.219C146.281 106.219 147.419 107.359 147.419 108.759C147.419 110.159 146.281 111.299 144.878 111.299C143.474 111.299 142.336 110.159 142.336 108.759C142.336 107.359 143.474 106.219 144.878 106.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M109.292 106.219C110.695 106.219 111.833 107.359 111.833 108.759C111.833 110.159 110.695 111.299 109.292 111.299C107.888 111.299 106.75 110.159 106.75 108.759C106.75 107.359 107.888 106.219 109.292 106.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M152.339 105.945C153.742 105.945 154.88 107.085 154.88 108.485C154.88 109.885 153.742 111.026 152.339 111.026C150.935 111.026 149.797 109.885 149.797 108.485C149.797 107.085 150.935 105.945 152.339 105.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M118.19 106.219C119.593 106.219 120.732 107.359 120.732 108.759C120.732 110.159 119.593 111.299 118.19 111.299C116.787 111.299 115.648 110.159 115.648 108.759C115.648 107.359 116.787 106.219 118.19 106.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M162.628 107.148C164.031 107.148 165.169 108.289 165.169 109.689C165.169 111.089 164.031 112.229 162.628 112.229C161.224 112.229 160.086 111.089 160.086 109.689C160.086 108.289 161.224 107.148 162.628 107.148Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M127.081 106.219C128.484 106.219 129.622 107.359 129.622 108.759C129.622 110.159 128.484 111.299 127.081 111.299C125.678 111.299 124.539 110.159 124.539 108.759C124.539 107.359 125.678 106.219 127.081 106.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M91.5026 106.219C92.9059 106.219 94.0443 107.359 94.0443 108.759C94.0443 110.159 92.9059 111.299 91.5026 111.299C90.0994 111.299 88.9609 110.159 88.9609 108.759C88.9609 107.359 90.0994 106.219 91.5026 106.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M135.979 106.219C137.382 106.219 138.52 107.359 138.52 108.759C138.52 110.159 137.382 111.299 135.979 111.299C134.576 111.299 133.438 110.159 133.438 108.759C133.438 107.359 134.576 106.219 135.979 106.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M55.9167 115.125C57.3199 115.125 58.4584 116.265 58.4584 117.665C58.4584 119.065 57.3199 120.205 55.9167 120.205C54.5135 120.205 53.375 119.065 53.375 117.665C53.375 116.265 54.5135 115.125 55.9167 115.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M100.393 115.125C101.796 115.125 102.935 116.265 102.935 117.665C102.935 119.065 101.796 120.205 100.393 120.205C98.99 120.205 97.8516 119.065 97.8516 117.665C97.8516 116.265 98.99 115.125 100.393 115.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M144.878 115.125C146.281 115.125 147.419 116.265 147.419 117.665C147.419 119.065 146.281 120.205 144.878 120.205C143.474 120.205 142.336 119.065 142.336 117.665C142.336 116.265 143.474 115.125 144.878 115.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M109.292 115.125C110.695 115.125 111.833 116.265 111.833 117.665C111.833 119.065 110.695 120.205 109.292 120.205C107.888 120.205 106.75 119.065 106.75 117.665C106.75 116.265 107.888 115.125 109.292 115.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M153.776 115.125C155.179 115.125 156.318 116.265 156.318 117.665C156.318 119.065 155.179 120.205 153.776 120.205C152.373 120.205 151.234 119.065 151.234 117.665C151.234 116.265 152.373 115.125 153.776 115.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M118.19 115.125C119.593 115.125 120.732 116.265 120.732 117.665C120.732 119.065 119.593 120.205 118.19 120.205C116.787 120.205 115.648 119.065 115.648 117.665C115.648 116.265 116.787 115.125 118.19 115.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M162.667 115.125C164.07 115.125 165.208 116.265 165.208 117.665C165.208 119.065 164.07 120.205 162.667 120.205C161.263 120.205 160.125 119.065 160.125 117.665C160.125 116.265 161.263 115.125 162.667 115.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M127.081 115.125C128.484 115.125 129.622 116.265 129.622 117.665C129.622 119.065 128.484 120.205 127.081 120.205C125.678 120.205 124.539 119.065 124.539 117.665C124.539 116.265 125.678 115.125 127.081 115.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M171.565 115.125C172.968 115.125 174.107 116.265 174.107 117.665C174.107 119.065 172.968 120.205 171.565 120.205C170.162 120.205 169.023 119.065 169.023 117.665C169.023 116.265 170.162 115.125 171.565 115.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M47.9479 112.344C49.3512 112.344 50.4897 113.484 50.4897 114.884C50.4897 116.284 49.3512 117.424 47.9479 117.424C46.5447 117.424 45.4062 116.284 45.4062 114.884C45.4062 113.484 46.5447 112.344 47.9479 112.344Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M91.5026 115.125C92.9059 115.125 94.0443 116.265 94.0443 117.665C94.0443 119.065 92.9059 120.205 91.5026 120.205C90.0994 120.205 88.9609 119.065 88.9609 117.665C88.9609 116.265 90.0994 115.125 91.5026 115.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M135.979 115.125C137.382 115.125 138.52 116.265 138.52 117.665C138.52 119.065 137.382 120.205 135.979 120.205C134.576 120.205 133.438 119.065 133.438 117.665C133.438 116.265 134.576 115.125 135.979 115.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M56.8151 123.773C58.2184 123.773 59.3568 124.914 59.3568 126.314C59.3568 127.714 58.2184 128.854 56.8151 128.854C55.4119 128.854 54.2734 127.714 54.2734 126.314C54.2734 124.914 55.4119 123.773 56.8151 123.773Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M100.393 124.039C101.796 124.039 102.935 125.179 102.935 126.579C102.935 127.979 101.796 129.119 100.393 129.119C98.99 129.119 97.8516 127.979 97.8516 126.579C97.8516 125.179 98.99 124.039 100.393 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M144.878 124.039C146.281 124.039 147.419 125.179 147.419 126.579C147.419 127.979 146.281 129.119 144.878 129.119C143.474 129.119 142.336 127.979 142.336 126.579C142.336 125.179 143.474 124.039 144.878 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M64.8151 124.039C66.2184 124.039 67.3568 125.179 67.3568 126.579C67.3568 127.979 66.2184 129.119 64.8151 129.119C63.4119 129.119 62.2734 127.979 62.2734 126.579C62.2734 125.179 63.4119 124.039 64.8151 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M109.292 124.039C110.695 124.039 111.833 125.179 111.833 126.579C111.833 127.979 110.695 129.119 109.292 129.119C107.888 129.119 106.75 127.979 106.75 126.579C106.75 125.179 107.888 124.039 109.292 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M153.776 124.039C155.179 124.039 156.318 125.179 156.318 126.579C156.318 127.979 155.179 129.119 153.776 129.119C152.373 129.119 151.234 127.979 151.234 126.579C151.234 125.179 152.373 124.039 153.776 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M118.19 124.039C119.593 124.039 120.732 125.179 120.732 126.579C120.732 127.979 119.593 129.119 118.19 129.119C116.787 129.119 115.648 127.979 115.648 126.579C115.648 125.179 116.787 124.039 118.19 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M162.667 124.039C164.07 124.039 165.208 125.179 165.208 126.579C165.208 127.979 164.07 129.119 162.667 129.119C161.263 129.119 160.125 127.979 160.125 126.579C160.125 125.179 161.263 124.039 162.667 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M207.081 123.375C208.484 123.375 209.622 124.515 209.622 125.915C209.622 127.315 208.484 128.455 207.081 128.455C205.678 128.455 204.539 127.315 204.539 125.915C204.539 124.515 205.678 123.375 207.081 123.375Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M127.081 124.039C128.484 124.039 129.622 125.179 129.622 126.579C129.622 127.979 128.484 129.119 127.081 129.119C125.678 129.119 124.539 127.979 124.539 126.579C124.539 125.179 125.678 124.039 127.081 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M171.565 124.039C172.968 124.039 174.107 125.179 174.107 126.579C174.107 127.979 172.968 129.119 171.565 129.119C170.162 129.119 169.023 127.979 169.023 126.579C169.023 125.179 170.162 124.039 171.565 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M219.292 122.898C220.695 122.898 221.833 124.039 221.833 125.439C221.833 126.839 220.695 127.979 219.292 127.979C217.888 127.979 216.75 126.839 216.75 125.439C216.75 124.039 217.888 122.898 219.292 122.898Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M91.5026 124.039C92.9059 124.039 94.0443 125.179 94.0443 126.579C94.0443 127.979 92.9059 129.119 91.5026 129.119C90.0994 129.119 88.9609 127.979 88.9609 126.579C88.9609 125.179 90.0994 124.039 91.5026 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M135.979 124.039C137.382 124.039 138.52 125.179 138.52 126.579C138.52 127.979 137.382 129.119 135.979 129.119C134.576 129.119 133.438 127.979 133.438 126.579C133.438 125.179 134.576 124.039 135.979 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M180.464 124.039C181.867 124.039 183.005 125.179 183.005 126.579C183.005 127.979 181.867 129.119 180.464 129.119C179.06 129.119 177.922 127.979 177.922 126.579C177.922 125.179 179.06 124.039 180.464 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M100.393 132.945C101.796 132.945 102.935 134.085 102.935 135.485C102.935 136.885 101.796 138.026 100.393 138.026C98.99 138.026 97.8516 136.885 97.8516 135.485C97.8516 134.085 98.99 132.945 100.393 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M144.878 132.945C146.281 132.945 147.419 134.085 147.419 135.485C147.419 136.885 146.281 138.026 144.878 138.026C143.474 138.026 142.336 136.885 142.336 135.485C142.336 134.085 143.474 132.945 144.878 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M189.355 132.945C190.758 132.945 191.896 134.085 191.896 135.485C191.896 136.885 190.758 138.026 189.355 138.026C187.952 138.026 186.812 136.885 186.812 135.485C186.812 134.085 187.952 132.945 189.355 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M63.8542 131.914C65.2574 131.914 66.3959 133.054 66.3959 134.454C66.3959 135.854 65.2574 136.994 63.8542 136.994C62.451 136.994 61.3125 135.854 61.3125 134.454C61.3125 133.054 62.451 131.914 63.8542 131.914Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M109.292 132.945C110.695 132.945 111.833 134.085 111.833 135.485C111.833 136.885 110.695 138.026 109.292 138.026C107.888 138.026 106.75 136.885 106.75 135.485C106.75 134.085 107.888 132.945 109.292 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M153.776 132.945C155.179 132.945 156.318 134.085 156.318 135.485C156.318 136.885 155.179 138.026 153.776 138.026C152.373 138.026 151.234 136.885 151.234 135.485C151.234 134.085 152.373 132.945 153.776 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M118.19 132.945C119.593 132.945 120.732 134.085 120.732 135.485C120.732 136.885 119.593 138.026 118.19 138.026C116.787 138.026 115.648 136.885 115.648 135.485C115.648 134.085 116.787 132.945 118.19 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M162.667 132.945C164.07 132.945 165.208 134.085 165.208 135.485C165.208 136.885 164.07 138.026 162.667 138.026C161.263 138.026 160.125 136.885 160.125 135.485C160.125 134.085 161.263 132.945 162.667 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M127.081 132.945C128.484 132.945 129.622 134.085 129.622 135.485C129.622 136.885 128.484 138.026 127.081 138.026C125.678 138.026 124.539 136.885 124.539 135.485C124.539 134.085 125.678 132.945 127.081 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M171.565 132.945C172.968 132.945 174.107 134.085 174.107 135.485C174.107 136.885 172.968 138.026 171.565 138.026C170.162 138.026 169.023 136.885 169.023 135.485C169.023 134.085 170.162 132.945 171.565 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M135.979 132.945C137.382 132.945 138.52 134.085 138.52 135.485C138.52 136.885 137.382 138.026 135.979 138.026C134.576 138.026 133.438 136.885 133.438 135.485C133.438 134.085 134.576 132.945 135.979 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M180.464 132.945C181.867 132.945 183.005 134.085 183.005 135.485C183.005 136.885 181.867 138.026 180.464 138.026C179.06 138.026 177.922 136.885 177.922 135.485C177.922 134.085 179.06 132.945 180.464 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M100.393 141.852C101.796 141.852 102.935 142.992 102.935 144.392C102.935 145.792 101.796 146.932 100.393 146.932C98.99 146.932 97.8516 145.792 97.8516 144.392C97.8516 142.992 98.99 141.852 100.393 141.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M144.878 141.852C146.281 141.852 147.419 142.992 147.419 144.392C147.419 145.792 146.281 146.932 144.878 146.932C143.474 146.932 142.336 145.792 142.336 144.392C142.336 142.992 143.474 141.852 144.878 141.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M189.355 141.852C190.758 141.852 191.896 142.992 191.896 144.392C191.896 145.792 190.758 146.932 189.355 146.932C187.952 146.932 186.812 145.792 186.812 144.392C186.812 142.992 187.952 141.852 189.355 141.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M109.292 141.852C110.695 141.852 111.833 142.992 111.833 144.392C111.833 145.792 110.695 146.932 109.292 146.932C107.888 146.932 106.75 145.792 106.75 144.392C106.75 142.992 107.888 141.852 109.292 141.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M153.776 141.852C155.179 141.852 156.318 142.992 156.318 144.392C156.318 145.792 155.179 146.932 153.776 146.932C152.373 146.932 151.234 145.792 151.234 144.392C151.234 142.992 152.373 141.852 153.776 141.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M198.253 141.852C199.656 141.852 200.794 142.992 200.794 144.392C200.794 145.792 199.656 146.932 198.253 146.932C196.849 146.932 195.711 145.792 195.711 144.392C195.711 142.992 196.849 141.852 198.253 141.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M118.19 141.852C119.593 141.852 120.732 142.992 120.732 144.392C120.732 145.792 119.593 146.932 118.19 146.932C116.787 146.932 115.648 145.792 115.648 144.392C115.648 142.992 116.787 141.852 118.19 141.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M162.667 141.852C164.07 141.852 165.208 142.992 165.208 144.392C165.208 145.792 164.07 146.932 162.667 146.932C161.263 146.932 160.125 145.792 160.125 144.392C160.125 142.992 161.263 141.852 162.667 141.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M127.081 141.852C128.484 141.852 129.622 142.992 129.622 144.392C129.622 145.792 128.484 146.932 127.081 146.932C125.678 146.932 124.539 145.792 124.539 144.392C124.539 142.992 125.678 141.852 127.081 141.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M171.565 141.852C172.968 141.852 174.107 142.992 174.107 144.392C174.107 145.792 172.968 146.932 171.565 146.932C170.162 146.932 169.023 145.792 169.023 144.392C169.023 142.992 170.162 141.852 171.565 141.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M219.315 143.742C220.718 143.742 221.857 144.882 221.857 146.282C221.857 147.682 220.718 148.822 219.315 148.822C217.912 148.822 216.773 147.682 216.773 146.282C216.773 144.882 217.912 143.742 219.315 143.742Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M135.979 141.852C137.382 141.852 138.52 142.992 138.52 144.392C138.52 145.792 137.382 146.932 135.979 146.932C134.576 146.932 133.438 145.792 133.438 144.392C133.438 142.992 134.576 141.852 135.979 141.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M180.464 141.852C181.867 141.852 183.005 142.992 183.005 144.392C183.005 145.792 181.867 146.932 180.464 146.932C179.06 146.932 177.922 145.792 177.922 144.392C177.922 142.992 179.06 141.852 180.464 141.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M227.432 156.594C228.836 156.594 229.974 157.734 229.974 159.134C229.974 160.534 228.836 161.674 227.432 161.674C226.029 161.674 224.891 160.534 224.891 159.134C224.891 157.734 226.029 156.594 227.432 156.594Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M144.878 150.766C146.281 150.766 147.419 151.906 147.419 153.306C147.419 154.706 146.281 155.846 144.878 155.846C143.474 155.846 142.336 154.706 142.336 153.306C142.336 151.906 143.474 150.766 144.878 150.766Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M189.355 150.766C190.758 150.766 191.896 151.906 191.896 153.306C191.896 154.706 190.758 155.846 189.355 155.846C187.952 155.846 186.812 154.706 186.812 153.306C186.812 151.906 187.952 150.766 189.355 150.766Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M109.987 150.75C111.39 150.75 112.529 151.89 112.529 153.29C112.529 154.69 111.39 155.83 109.987 155.83C108.584 155.83 107.445 154.69 107.445 153.29C107.445 151.89 108.584 150.75 109.987 150.75Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M153.776 150.766C155.179 150.766 156.318 151.906 156.318 153.306C156.318 154.706 155.179 155.846 153.776 155.846C152.373 155.846 151.234 154.706 151.234 153.306C151.234 151.906 152.373 150.766 153.776 150.766Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M197.057 150.133C198.461 150.133 199.599 151.273 199.599 152.673C199.599 154.073 198.461 155.213 197.057 155.213C195.654 155.213 194.516 154.073 194.516 152.673C194.516 151.273 195.654 150.133 197.057 150.133Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M76.1901 149C77.5934 149 78.7318 150.14 78.7318 151.54C78.7318 152.94 77.5934 154.08 76.1901 154.08C74.7869 154.08 73.6484 152.94 73.6484 151.54C73.6484 150.14 74.7869 149 76.1901 149Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M118.19 150.766C119.593 150.766 120.732 151.906 120.732 153.306C120.732 154.706 119.593 155.846 118.19 155.846C116.787 155.846 115.648 154.706 115.648 153.306C115.648 151.906 116.787 150.766 118.19 150.766Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M162.667 150.766C164.07 150.766 165.208 151.906 165.208 153.306C165.208 154.706 164.07 155.846 162.667 155.846C161.263 155.846 160.125 154.706 160.125 153.306C160.125 151.906 161.263 150.766 162.667 150.766Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M127.081 150.766C128.484 150.766 129.622 151.906 129.622 153.306C129.622 154.706 128.484 155.846 127.081 155.846C125.678 155.846 124.539 154.706 124.539 153.306C124.539 151.906 125.678 150.766 127.081 150.766Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M171.565 150.766C172.968 150.766 174.107 151.906 174.107 153.306C174.107 154.706 172.968 155.846 171.565 155.846C170.162 155.846 169.023 154.706 169.023 153.306C169.023 151.906 170.162 150.766 171.565 150.766Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M135.979 150.766C137.382 150.766 138.52 151.906 138.52 153.306C138.52 154.706 137.382 155.846 135.979 155.846C134.576 155.846 133.438 154.706 133.438 153.306C133.438 151.906 134.576 150.766 135.979 150.766Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M180.464 150.766C181.867 150.766 183.005 151.906 183.005 153.306C183.005 154.706 181.867 155.846 180.464 155.846C179.06 155.846 177.922 154.706 177.922 153.306C177.922 151.906 179.06 150.766 180.464 150.766Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M222.456 150.766C223.859 150.766 224.997 151.906 224.997 153.306C224.997 154.706 223.859 155.846 222.456 155.846C221.053 155.846 219.914 154.706 219.914 153.306C219.914 151.906 221.053 150.766 222.456 150.766Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M144.878 159.672C146.281 159.672 147.419 160.812 147.419 162.212C147.419 163.612 146.281 164.752 144.878 164.752C143.474 164.752 142.336 163.612 142.336 162.212C142.336 160.812 143.474 159.672 144.878 159.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M189.355 159.672C190.758 159.672 191.896 160.812 191.896 162.212C191.896 163.612 190.758 164.752 189.355 164.752C187.952 164.752 186.812 163.612 186.812 162.212C186.812 160.812 187.952 159.672 189.355 159.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M153.776 159.672C155.179 159.672 156.318 160.812 156.318 162.212C156.318 163.612 155.179 164.752 153.776 164.752C152.373 164.752 151.234 163.612 151.234 162.212C151.234 160.812 152.373 159.672 153.776 159.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M197.042 159.633C198.445 159.633 199.583 160.773 199.583 162.173C199.583 163.573 198.445 164.713 197.042 164.713C195.638 164.713 194.5 163.573 194.5 162.173C194.5 160.773 195.638 159.633 197.042 159.633Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M77.1511 162.688C78.5543 162.688 79.6928 163.827 79.6928 165.227C79.6928 166.627 78.5543 167.768 77.1511 167.768C75.7478 167.768 74.6094 166.627 74.6094 165.227C74.6094 163.827 75.7478 162.688 77.1511 162.688Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M118.19 159.672C119.593 159.672 120.732 160.812 120.732 162.212C120.732 163.612 119.593 164.752 118.19 164.752C116.787 164.752 115.648 163.612 115.648 162.212C115.648 160.812 116.787 159.672 118.19 159.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M162.667 159.672C164.07 159.672 165.208 160.812 165.208 162.212C165.208 163.612 164.07 164.752 162.667 164.752C161.263 164.752 160.125 163.612 160.125 162.212C160.125 160.812 161.263 159.672 162.667 159.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M80.0573 155.891C81.4605 155.891 82.599 157.031 82.599 158.431C82.599 159.831 81.4605 160.971 80.0573 160.971C78.6541 160.971 77.5156 159.831 77.5156 158.431C77.5156 157.031 78.6541 155.891 80.0573 155.891Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M127.081 159.672C128.484 159.672 129.622 160.812 129.622 162.212C129.622 163.612 128.484 164.752 127.081 164.752C125.678 164.752 124.539 163.612 124.539 162.212C124.539 160.812 125.678 159.672 127.081 159.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M171.565 159.672C172.968 159.672 174.107 160.812 174.107 162.212C174.107 163.612 172.968 164.752 171.565 164.752C170.162 164.752 169.023 163.612 169.023 162.212C169.023 160.812 170.162 159.672 171.565 159.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M217.932 158.367C219.336 158.367 220.474 159.507 220.474 160.907C220.474 162.307 219.336 163.447 217.932 163.447C216.529 163.447 215.391 162.307 215.391 160.907C215.391 159.507 216.529 158.367 217.932 158.367Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M135.979 159.672C137.382 159.672 138.52 160.812 138.52 162.212C138.52 163.612 137.382 164.752 135.979 164.752C134.576 164.752 133.438 163.612 133.438 162.212C133.438 160.812 134.576 159.672 135.979 159.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M180.464 159.672C181.867 159.672 183.005 160.812 183.005 162.212C183.005 163.612 181.867 164.752 180.464 164.752C179.06 164.752 177.922 163.612 177.922 162.212C177.922 160.812 179.06 159.672 180.464 159.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M144.878 168.586C146.281 168.586 147.419 169.726 147.419 171.126C147.419 172.526 146.281 173.666 144.878 173.666C143.474 173.666 142.336 172.526 142.336 171.126C142.336 169.726 143.474 168.586 144.878 168.586Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M189.355 168.586C190.758 168.586 191.896 169.726 191.896 171.126C191.896 172.526 190.758 173.666 189.355 173.666C187.952 173.666 186.812 172.526 186.812 171.126C186.812 169.726 187.952 168.586 189.355 168.586Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M153.776 168.586C155.179 168.586 156.318 169.726 156.318 171.126C156.318 172.526 155.179 173.666 153.776 173.666C152.373 173.666 151.234 172.526 151.234 171.126C151.234 169.726 152.373 168.586 153.776 168.586Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M162.667 168.586C164.07 168.586 165.208 169.726 165.208 171.126C165.208 172.526 164.07 173.666 162.667 173.666C161.263 173.666 160.125 172.526 160.125 171.126C160.125 169.726 161.263 168.586 162.667 168.586Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M127.081 168.586C128.484 168.586 129.622 169.726 129.622 171.126C129.622 172.526 128.484 173.666 127.081 173.666C125.678 173.666 124.539 172.526 124.539 171.126C124.539 169.726 125.678 168.586 127.081 168.586Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M171.565 168.586C172.968 168.586 174.107 169.726 174.107 171.126C174.107 172.526 172.968 173.666 171.565 173.666C170.162 173.666 169.023 172.526 169.023 171.126C169.023 169.726 170.162 168.586 171.565 168.586Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M215.971 164.836C217.375 164.836 218.513 165.976 218.513 167.376C218.513 168.776 217.375 169.916 215.971 169.916C214.568 169.916 213.43 168.776 213.43 167.376C213.43 165.976 214.568 164.836 215.971 164.836Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M135.979 168.586C137.382 168.586 138.52 169.726 138.52 171.126C138.52 172.526 137.382 173.666 135.979 173.666C134.576 173.666 133.438 172.526 133.438 171.126C133.438 169.726 134.576 168.586 135.979 168.586Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M180.464 168.586C181.867 168.586 183.005 169.726 183.005 171.126C183.005 172.526 181.867 173.666 180.464 173.666C179.06 173.666 177.922 172.526 177.922 171.126C177.922 169.726 179.06 168.586 180.464 168.586Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M144.878 177.492C146.281 177.492 147.419 178.632 147.419 180.032C147.419 181.432 146.281 182.572 144.878 182.572C143.474 182.572 142.336 181.432 142.336 180.032C142.336 178.632 143.474 177.492 144.878 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M189.355 177.492C190.758 177.492 191.896 178.632 191.896 180.032C191.896 181.432 190.758 182.572 189.355 182.572C187.952 182.572 186.812 181.432 186.812 180.032C186.812 178.632 187.952 177.492 189.355 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M153.776 177.492C155.179 177.492 156.318 178.632 156.318 180.032C156.318 181.432 155.179 182.572 153.776 182.572C152.373 182.572 151.234 181.432 151.234 180.032C151.234 178.632 152.373 177.492 153.776 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M198.253 177.492C199.656 177.492 200.794 178.632 200.794 180.032C200.794 181.432 199.656 182.572 198.253 182.572C196.849 182.572 195.711 181.432 195.711 180.032C195.711 178.632 196.849 177.492 198.253 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M162.667 177.492C164.07 177.492 165.208 178.632 165.208 180.032C165.208 181.432 164.07 182.572 162.667 182.572C161.263 182.572 160.125 181.432 160.125 180.032C160.125 178.632 161.263 177.492 162.667 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M207.151 177.492C208.554 177.492 209.693 178.632 209.693 180.032C209.693 181.432 208.554 182.572 207.151 182.572C205.748 182.572 204.609 181.432 204.609 180.032C204.609 178.632 205.748 177.492 207.151 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M84.9167 174.711C86.3199 174.711 87.4584 175.851 87.4584 177.251C87.4584 178.651 86.3199 179.791 84.9167 179.791C83.5135 179.791 82.375 178.651 82.375 177.251C82.375 175.851 83.5135 174.711 84.9167 174.711Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M127.081 177.492C128.484 177.492 129.622 178.632 129.622 180.032C129.622 181.432 128.484 182.572 127.081 182.572C125.678 182.572 124.539 181.432 124.539 180.032C124.539 178.632 125.678 177.492 127.081 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M171.565 177.492C172.968 177.492 174.107 178.632 174.107 180.032C174.107 181.432 172.968 182.572 171.565 182.572C170.162 182.572 169.023 181.432 169.023 180.032C169.023 178.632 170.162 177.492 171.565 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M89.7136 179.68C91.1168 179.68 92.2553 180.82 92.2553 182.22C92.2553 183.62 91.1168 184.76 89.7136 184.76C88.3103 184.76 87.1719 183.62 87.1719 182.22C87.1719 180.82 88.3103 179.68 89.7136 179.68Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M135.979 177.492C137.382 177.492 138.52 178.632 138.52 180.032C138.52 181.432 137.382 182.572 135.979 182.572C134.576 182.572 133.438 181.432 133.438 180.032C133.438 178.632 134.576 177.492 135.979 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M180.464 177.492C181.867 177.492 183.005 178.632 183.005 180.032C183.005 181.432 181.867 182.572 180.464 182.572C179.06 182.572 177.922 181.432 177.922 180.032C177.922 178.632 179.06 177.492 180.464 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M144.878 186.398C146.281 186.398 147.419 187.539 147.419 188.939C147.419 190.339 146.281 191.479 144.878 191.479C143.474 191.479 142.336 190.339 142.336 188.939C142.336 187.539 143.474 186.398 144.878 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M189.355 186.398C190.758 186.398 191.896 187.539 191.896 188.939C191.896 190.339 190.758 191.479 189.355 191.479C187.952 191.479 186.812 190.339 186.812 188.939C186.812 187.539 187.952 186.398 189.355 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M153.776 186.398C155.179 186.398 156.318 187.539 156.318 188.939C156.318 190.339 155.179 191.479 153.776 191.479C152.373 191.479 151.234 190.339 151.234 188.939C151.234 187.539 152.373 186.398 153.776 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M198.253 186.398C199.656 186.398 200.794 187.539 200.794 188.939C200.794 190.339 199.656 191.479 198.253 191.479C196.849 191.479 195.711 190.339 195.711 188.939C195.711 187.539 196.849 186.398 198.253 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M162.667 186.398C164.07 186.398 165.208 187.539 165.208 188.939C165.208 190.339 164.07 191.479 162.667 191.479C161.263 191.479 160.125 190.339 160.125 188.939C160.125 187.539 161.263 186.398 162.667 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M207.151 186.398C208.554 186.398 209.693 187.539 209.693 188.939C209.693 190.339 208.554 191.479 207.151 191.479C205.748 191.479 204.609 190.339 204.609 188.939C204.609 187.539 205.748 186.398 207.151 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M84.2603 183.414C85.6636 183.414 86.802 184.554 86.802 185.954C86.802 187.354 85.6636 188.494 84.2603 188.494C82.8571 188.494 81.7188 187.354 81.7188 185.954C81.7188 184.554 82.8571 183.414 84.2603 183.414Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M127.674 186.398C129.078 186.398 130.216 187.539 130.216 188.939C130.216 190.339 129.078 191.479 127.674 191.479C126.271 191.479 125.133 190.339 125.133 188.939C125.133 187.539 126.271 186.398 127.674 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M171.565 186.398C172.968 186.398 174.107 187.539 174.107 188.939C174.107 190.339 172.968 191.479 171.565 191.479C170.162 191.479 169.023 190.339 169.023 188.939C169.023 187.539 170.162 186.398 171.565 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M216.042 186.398C217.445 186.398 218.583 187.539 218.583 188.939C218.583 190.339 217.445 191.479 216.042 191.479C214.638 191.479 213.5 190.339 213.5 188.939C213.5 187.539 214.638 186.398 216.042 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M93.8542 187.352C95.2574 187.352 96.3959 188.492 96.3959 189.892C96.3959 191.292 95.2574 192.432 93.8542 192.432C92.451 192.432 91.3125 191.292 91.3125 189.892C91.3125 188.492 92.451 187.352 93.8542 187.352Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M135.979 186.398C137.382 186.398 138.52 187.539 138.52 188.939C138.52 190.339 137.382 191.479 135.979 191.479C134.576 191.479 133.438 190.339 133.438 188.939C133.438 187.539 134.576 186.398 135.979 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M180.464 186.398C181.867 186.398 183.005 187.539 183.005 188.939C183.005 190.339 181.867 191.479 180.464 191.479C179.06 191.479 177.922 190.339 177.922 188.939C177.922 187.539 179.06 186.398 180.464 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M144.878 195.312C146.281 195.312 147.419 196.454 147.419 197.854C147.419 199.254 146.281 200.394 144.878 200.394C143.474 200.394 142.336 199.254 142.336 197.854C142.336 196.454 143.474 195.312 144.878 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M189.355 195.312C190.758 195.312 191.896 196.454 191.896 197.854C191.896 199.254 190.758 200.394 189.355 200.394C187.952 200.394 186.812 199.254 186.812 197.854C186.812 196.454 187.952 195.312 189.355 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M153.776 195.312C155.179 195.312 156.318 196.454 156.318 197.854C156.318 199.254 155.179 200.394 153.776 200.394C152.373 200.394 151.234 199.254 151.234 197.854C151.234 196.454 152.373 195.312 153.776 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M198.253 195.312C199.656 195.312 200.794 196.454 200.794 197.854C200.794 199.254 199.656 200.394 198.253 200.394C196.849 200.394 195.711 199.254 195.711 197.854C195.711 196.454 196.849 195.312 198.253 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M242.729 195.312C244.132 195.312 245.27 196.454 245.27 197.854C245.27 199.254 244.132 200.394 242.729 200.394C241.326 200.394 240.188 199.254 240.188 197.854C240.188 196.454 241.326 195.312 242.729 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M162.667 195.312C164.07 195.312 165.208 196.454 165.208 197.854C165.208 199.254 164.07 200.394 162.667 200.394C161.263 200.394 160.125 199.254 160.125 197.854C160.125 196.454 161.263 195.312 162.667 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M207.151 195.312C208.554 195.312 209.693 196.454 209.693 197.854C209.693 199.254 208.554 200.394 207.151 200.394C205.748 200.394 204.609 199.254 204.609 197.854C204.609 196.454 205.748 195.312 207.151 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M171.565 195.312C172.968 195.312 174.107 196.454 174.107 197.854C174.107 199.254 172.968 200.394 171.565 200.394C170.162 200.394 169.023 199.254 169.023 197.854C169.023 196.454 170.162 195.312 171.565 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M216.042 195.312C217.445 195.312 218.583 196.454 218.583 197.854C218.583 199.254 217.445 200.394 216.042 200.394C214.638 200.394 213.5 199.254 213.5 197.854C213.5 196.454 214.638 195.312 216.042 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M91.698 193.648C93.1013 193.648 94.2397 194.789 94.2397 196.189C94.2397 197.589 93.1013 198.729 91.698 198.729C90.2948 198.729 89.1562 197.589 89.1562 196.189C89.1562 194.789 90.2948 193.648 91.698 193.648Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M135.979 195.312C137.382 195.312 138.52 196.454 138.52 197.854C138.52 199.254 137.382 200.394 135.979 200.394C134.576 200.394 133.438 199.254 133.438 197.854C133.438 196.454 134.576 195.312 135.979 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M180.464 195.312C181.867 195.312 183.005 196.454 183.005 197.854C183.005 199.254 181.867 200.394 180.464 200.394C179.06 200.394 177.922 199.254 177.922 197.854C177.922 196.454 179.06 195.312 180.464 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M104.62 202.758C106.023 202.758 107.162 203.898 107.162 205.298C107.162 206.698 106.023 207.838 104.62 207.838C103.217 207.838 102.078 206.698 102.078 205.298C102.078 203.898 103.217 202.758 104.62 202.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M144.878 204.219C146.281 204.219 147.419 205.359 147.419 206.759C147.419 208.159 146.281 209.299 144.878 209.299C143.474 209.299 142.336 208.159 142.336 206.759C142.336 205.359 143.474 204.219 144.878 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M189.355 204.219C190.758 204.219 191.896 205.359 191.896 206.759C191.896 208.159 190.758 209.299 189.355 209.299C187.952 209.299 186.812 208.159 186.812 206.759C186.812 205.359 187.952 204.219 189.355 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M234.299 199.312C235.703 199.312 236.841 200.454 236.841 201.854C236.841 203.254 235.703 204.394 234.299 204.394C232.896 204.394 231.758 203.254 231.758 201.854C231.758 200.454 232.896 199.312 234.299 199.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M109.19 208.922C110.593 208.922 111.732 210.062 111.732 211.462C111.732 212.862 110.593 214.002 109.19 214.002C107.787 214.002 106.648 212.862 106.648 211.462C106.648 210.062 107.787 208.922 109.19 208.922Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M153.776 204.219C155.179 204.219 156.318 205.359 156.318 206.759C156.318 208.159 155.179 209.299 153.776 209.299C152.373 209.299 151.234 208.159 151.234 206.759C151.234 205.359 152.373 204.219 153.776 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M198.253 204.219C199.656 204.219 200.794 205.359 200.794 206.759C200.794 208.159 199.656 209.299 198.253 209.299C196.849 209.299 195.711 208.159 195.711 206.759C195.711 205.359 196.849 204.219 198.253 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M162.667 204.219C164.07 204.219 165.208 205.359 165.208 206.759C165.208 208.159 164.07 209.299 162.667 209.299C161.263 209.299 160.125 208.159 160.125 206.759C160.125 205.359 161.263 204.219 162.667 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M207.151 204.219C208.554 204.219 209.693 205.359 209.693 206.759C209.693 208.159 208.554 209.299 207.151 209.299C205.748 209.299 204.609 208.159 204.609 206.759C204.609 205.359 205.748 204.219 207.151 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M171.565 204.219C172.968 204.219 174.107 205.359 174.107 206.759C174.107 208.159 172.968 209.299 171.565 209.299C170.162 209.299 169.023 208.159 169.023 206.759C169.023 205.359 170.162 204.219 171.565 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M216.042 204.219C217.445 204.219 218.583 205.359 218.583 206.759C218.583 208.159 217.445 209.299 216.042 209.299C214.638 209.299 213.5 208.159 213.5 206.759C213.5 205.359 214.638 204.219 216.042 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M135.979 204.219C137.382 204.219 138.52 205.359 138.52 206.759C138.52 208.159 137.382 209.299 135.979 209.299C134.576 209.299 133.438 208.159 133.438 206.759C133.438 205.359 134.576 204.219 135.979 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M180.464 204.219C181.867 204.219 183.005 205.359 183.005 206.759C183.005 208.159 181.867 209.299 180.464 209.299C179.06 209.299 177.922 208.159 177.922 206.759C177.922 205.359 179.06 204.219 180.464 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M224.94 204.219C226.343 204.219 227.482 205.359 227.482 206.759C227.482 208.159 226.343 209.299 224.94 209.299C223.537 209.299 222.398 208.159 222.398 206.759C222.398 205.359 223.537 204.219 224.94 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M144.878 213.125C146.281 213.125 147.419 214.265 147.419 215.665C147.419 217.065 146.281 218.205 144.878 218.205C143.474 218.205 142.336 217.065 142.336 215.665C142.336 214.265 143.474 213.125 144.878 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M189.355 213.125C190.758 213.125 191.896 214.265 191.896 215.665C191.896 217.065 190.758 218.205 189.355 218.205C187.952 218.205 186.812 217.065 186.812 215.665C186.812 214.265 187.952 213.125 189.355 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M233.831 213.125C235.234 213.125 236.372 214.265 236.372 215.665C236.372 217.065 235.234 218.205 233.831 218.205C232.428 218.205 231.289 217.065 231.289 215.665C231.289 214.265 232.428 213.125 233.831 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M153.776 213.125C155.179 213.125 156.318 214.265 156.318 215.665C156.318 217.065 155.179 218.205 153.776 218.205C152.373 218.205 151.234 217.065 151.234 215.665C151.234 214.265 152.373 213.125 153.776 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M198.253 213.125C199.656 213.125 200.794 214.265 200.794 215.665C200.794 217.065 199.656 218.205 198.253 218.205C196.849 218.205 195.711 217.065 195.711 215.665C195.711 214.265 196.849 213.125 198.253 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M242.729 213.125C244.132 213.125 245.27 214.265 245.27 215.665C245.27 217.065 244.132 218.205 242.729 218.205C241.326 218.205 240.188 217.065 240.188 215.665C240.188 214.265 241.326 213.125 242.729 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M162.667 213.125C164.07 213.125 165.208 214.265 165.208 215.665C165.208 217.065 164.07 218.205 162.667 218.205C161.263 218.205 160.125 217.065 160.125 215.665C160.125 214.265 161.263 213.125 162.667 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M207.151 213.125C208.554 213.125 209.693 214.265 209.693 215.665C209.693 217.065 208.554 218.205 207.151 218.205C205.748 218.205 204.609 217.065 204.609 215.665C204.609 214.265 205.748 213.125 207.151 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M171.565 213.125C172.968 213.125 174.107 214.265 174.107 215.665C174.107 217.065 172.968 218.205 171.565 218.205C170.162 218.205 169.023 217.065 169.023 215.665C169.023 214.265 170.162 213.125 171.565 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M216.042 213.125C217.445 213.125 218.583 214.265 218.583 215.665C218.583 217.065 217.445 218.205 216.042 218.205C214.638 218.205 213.5 217.065 213.5 215.665C213.5 214.265 214.638 213.125 216.042 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M137.105 212.844C138.508 212.844 139.646 213.984 139.646 215.384C139.646 216.784 138.508 217.924 137.105 217.924C135.702 217.924 134.562 216.784 134.562 215.384C134.562 213.984 135.702 212.844 137.105 212.844Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M180.464 213.125C181.867 213.125 183.005 214.265 183.005 215.665C183.005 217.065 181.867 218.205 180.464 218.205C179.06 218.205 177.922 217.065 177.922 215.665C177.922 214.265 179.06 213.125 180.464 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M224.94 213.125C226.343 213.125 227.482 214.265 227.482 215.665C227.482 217.065 226.343 218.205 224.94 218.205C223.537 218.205 222.398 217.065 222.398 215.665C222.398 214.265 223.537 213.125 224.94 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M146.065 221.969C147.468 221.969 148.607 223.109 148.607 224.509C148.607 225.909 147.468 227.049 146.065 227.049C144.662 227.049 143.523 225.909 143.523 224.509C143.523 223.109 144.662 221.969 146.065 221.969Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M189.355 222.039C190.758 222.039 191.896 223.179 191.896 224.579C191.896 225.979 190.758 227.119 189.355 227.119C187.952 227.119 186.812 225.979 186.812 224.579C186.812 223.179 187.952 222.039 189.355 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M233.831 222.039C235.234 222.039 236.372 223.179 236.372 224.579C236.372 225.979 235.234 227.119 233.831 227.119C232.428 227.119 231.289 225.979 231.289 224.579C231.289 223.179 232.428 222.039 233.831 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M113.76 216.469C115.164 216.469 116.302 217.609 116.302 219.009C116.302 220.409 115.164 221.549 113.76 221.549C112.357 221.549 111.219 220.409 111.219 219.009C111.219 217.609 112.357 216.469 113.76 216.469Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M153.776 222.039C155.179 222.039 156.318 223.179 156.318 224.579C156.318 225.979 155.179 227.119 153.776 227.119C152.373 227.119 151.234 225.979 151.234 224.579C151.234 223.179 152.373 222.039 153.776 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M198.253 222.039C199.656 222.039 200.794 223.179 200.794 224.579C200.794 225.979 199.656 227.119 198.253 227.119C196.849 227.119 195.711 225.979 195.711 224.579C195.711 223.179 196.849 222.039 198.253 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M242.729 222.039C244.132 222.039 245.27 223.179 245.27 224.579C245.27 225.979 244.132 227.119 242.729 227.119C241.326 227.119 240.188 225.979 240.188 224.579C240.188 223.179 241.326 222.039 242.729 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M118.19 222.039C119.593 222.039 120.732 223.179 120.732 224.579C120.732 225.979 119.593 227.119 118.19 227.119C116.787 227.119 115.648 225.979 115.648 224.579C115.648 223.179 116.787 222.039 118.19 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M162.667 222.039C164.07 222.039 165.208 223.179 165.208 224.579C165.208 225.979 164.07 227.119 162.667 227.119C161.263 227.119 160.125 225.979 160.125 224.579C160.125 223.179 161.263 222.039 162.667 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M207.151 222.039C208.554 222.039 209.693 223.179 209.693 224.579C209.693 225.979 208.554 227.119 207.151 227.119C205.748 227.119 204.609 225.979 204.609 224.579C204.609 223.179 205.748 222.039 207.151 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M171.565 222.039C172.968 222.039 174.107 223.179 174.107 224.579C174.107 225.979 172.968 227.119 171.565 227.119C170.162 227.119 169.023 225.979 169.023 224.579C169.023 223.179 170.162 222.039 171.565 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M216.042 222.039C217.445 222.039 218.583 223.179 218.583 224.579C218.583 225.979 217.445 227.119 216.042 227.119C214.638 227.119 213.5 225.979 213.5 224.579C213.5 223.179 214.638 222.039 216.042 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M180.464 222.039C181.867 222.039 183.005 223.179 183.005 224.579C183.005 225.979 181.867 227.119 180.464 227.119C179.06 227.119 177.922 225.979 177.922 224.579C177.922 223.179 179.06 222.039 180.464 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M224.94 222.039C226.343 222.039 227.482 223.179 227.482 224.579C227.482 225.979 226.343 227.119 224.94 227.119C223.537 227.119 222.398 225.979 222.398 224.579C222.398 223.179 223.537 222.039 224.94 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M189.355 230.945C190.758 230.945 191.896 232.085 191.896 233.485C191.896 234.885 190.758 236.026 189.355 236.026C187.952 236.026 186.812 234.885 186.812 233.485C186.812 232.085 187.952 230.945 189.355 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M233.831 230.945C235.234 230.945 236.372 232.085 236.372 233.485C236.372 234.885 235.234 236.026 233.831 236.026C232.428 236.026 231.289 234.885 231.289 233.485C231.289 232.085 232.428 230.945 233.831 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M153.776 230.945C155.179 230.945 156.318 232.085 156.318 233.485C156.318 234.885 155.179 236.026 153.776 236.026C152.373 236.026 151.234 234.885 151.234 233.485C151.234 232.085 152.373 230.945 153.776 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M198.253 230.945C199.656 230.945 200.794 232.085 200.794 233.485C200.794 234.885 199.656 236.026 198.253 236.026C196.849 236.026 195.711 234.885 195.711 233.485C195.711 232.085 196.849 230.945 198.253 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M242.729 230.945C244.132 230.945 245.27 232.085 245.27 233.485C245.27 234.885 244.132 236.026 242.729 236.026C241.326 236.026 240.188 234.885 240.188 233.485C240.188 232.085 241.326 230.945 242.729 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M121.534 228.727C122.937 228.727 124.076 229.867 124.076 231.267C124.076 232.667 122.937 233.807 121.534 233.807C120.131 233.807 118.992 232.667 118.992 231.267C118.992 229.867 120.131 228.727 121.534 228.727Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M162.667 230.945C164.07 230.945 165.208 232.085 165.208 233.485C165.208 234.885 164.07 236.026 162.667 236.026C161.263 236.026 160.125 234.885 160.125 233.485C160.125 232.085 161.263 230.945 162.667 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M207.151 230.945C208.554 230.945 209.693 232.085 209.693 233.485C209.693 234.885 208.554 236.026 207.151 236.026C205.748 236.026 204.609 234.885 204.609 233.485C204.609 232.085 205.748 230.945 207.151 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M171.565 230.945C172.968 230.945 174.107 232.085 174.107 233.485C174.107 234.885 172.968 236.026 171.565 236.026C170.162 236.026 169.023 234.885 169.023 233.485C169.023 232.085 170.162 230.945 171.565 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M216.042 230.945C217.445 230.945 218.583 232.085 218.583 233.485C218.583 234.885 217.445 236.026 216.042 236.026C214.638 236.026 213.5 234.885 213.5 233.485C213.5 232.085 214.638 230.945 216.042 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M180.464 230.945C181.867 230.945 183.005 232.085 183.005 233.485C183.005 234.885 181.867 236.026 180.464 236.026C179.06 236.026 177.922 234.885 177.922 233.485C177.922 232.085 179.06 230.945 180.464 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M224.94 230.945C226.343 230.945 227.482 232.085 227.482 233.485C227.482 234.885 226.343 236.026 224.94 236.026C223.537 236.026 222.398 234.885 222.398 233.485C222.398 232.085 223.537 230.945 224.94 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M189.355 239.852C190.758 239.852 191.896 240.992 191.896 242.392C191.896 243.792 190.758 244.932 189.355 244.932C187.952 244.932 186.812 243.792 186.812 242.392C186.812 240.992 187.952 239.852 189.355 239.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M233.831 239.852C235.234 239.852 236.372 240.992 236.372 242.392C236.372 243.792 235.234 244.932 233.831 244.932C232.428 244.932 231.289 243.792 231.289 242.392C231.289 240.992 232.428 239.852 233.831 239.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M198.253 239.852C199.656 239.852 200.794 240.992 200.794 242.392C200.794 243.792 199.656 244.932 198.253 244.932C196.849 244.932 195.711 243.792 195.711 242.392C195.711 240.992 196.849 239.852 198.253 239.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M242.729 239.852C244.132 239.852 245.27 240.992 245.27 242.392C245.27 243.792 244.132 244.932 242.729 244.932C241.326 244.932 240.188 243.792 240.188 242.392C240.188 240.992 241.326 239.852 242.729 239.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M162.667 239.852C164.07 239.852 165.208 240.992 165.208 242.392C165.208 243.792 164.07 244.932 162.667 244.932C161.263 244.932 160.125 243.792 160.125 242.392C160.125 240.992 161.263 239.852 162.667 239.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M207.151 239.852C208.554 239.852 209.693 240.992 209.693 242.392C209.693 243.792 208.554 244.932 207.151 244.932C205.748 244.932 204.609 243.792 204.609 242.392C204.609 240.992 205.748 239.852 207.151 239.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M171.565 239.852C172.968 239.852 174.107 240.992 174.107 242.392C174.107 243.792 172.968 244.932 171.565 244.932C170.162 244.932 169.023 243.792 169.023 242.392C169.023 240.992 170.162 239.852 171.565 239.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M216.042 239.852C217.445 239.852 218.583 240.992 218.583 242.392C218.583 243.792 217.445 244.932 216.042 244.932C214.638 244.932 213.5 243.792 213.5 242.392C213.5 240.992 214.638 239.852 216.042 239.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M180.464 239.852C181.867 239.852 183.005 240.992 183.005 242.392C183.005 243.792 181.867 244.932 180.464 244.932C179.06 244.932 177.922 243.792 177.922 242.392C177.922 240.992 179.06 239.852 180.464 239.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M224.94 239.852C226.343 239.852 227.482 240.992 227.482 242.392C227.482 243.792 226.343 244.932 224.94 244.932C223.537 244.932 222.398 243.792 222.398 242.392C222.398 240.992 223.537 239.852 224.94 239.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M189.355 248.758C190.758 248.758 191.896 249.898 191.896 251.298C191.896 252.698 190.758 253.838 189.355 253.838C187.952 253.838 186.812 252.698 186.812 251.298C186.812 249.898 187.952 248.758 189.355 248.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M233.831 248.758C235.234 248.758 236.372 249.898 236.372 251.298C236.372 252.698 235.234 253.838 233.831 253.838C232.428 253.838 231.289 252.698 231.289 251.298C231.289 249.898 232.428 248.758 233.831 248.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M198.253 248.758C199.656 248.758 200.794 249.898 200.794 251.298C200.794 252.698 199.656 253.838 198.253 253.838C196.849 253.838 195.711 252.698 195.711 251.298C195.711 249.898 196.849 248.758 198.253 248.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M242.729 248.758C244.132 248.758 245.27 249.898 245.27 251.298C245.27 252.698 244.132 253.838 242.729 253.838C241.326 253.838 240.188 252.698 240.188 251.298C240.188 249.898 241.326 248.758 242.729 248.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M207.151 248.758C208.554 248.758 209.693 249.898 209.693 251.298C209.693 252.698 208.554 253.838 207.151 253.838C205.748 253.838 204.609 252.698 204.609 251.298C204.609 249.898 205.748 248.758 207.151 248.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M171.565 248.758C172.968 248.758 174.107 249.898 174.107 251.298C174.107 252.698 172.968 253.838 171.565 253.838C170.162 253.838 169.023 252.698 169.023 251.298C169.023 249.898 170.162 248.758 171.565 248.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M216.042 248.758C217.445 248.758 218.583 249.898 218.583 251.298C218.583 252.698 217.445 253.838 216.042 253.838C214.638 253.838 213.5 252.698 213.5 251.298C213.5 249.898 214.638 248.758 216.042 248.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M180.464 248.758C181.867 248.758 183.005 249.898 183.005 251.298C183.005 252.698 181.867 253.838 180.464 253.838C179.06 253.838 177.922 252.698 177.922 251.298C177.922 249.898 179.06 248.758 180.464 248.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M224.94 248.758C226.343 248.758 227.482 249.898 227.482 251.298C227.482 252.698 226.343 253.838 224.94 253.838C223.537 253.838 222.398 252.698 222.398 251.298C222.398 249.898 223.537 248.758 224.94 248.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M189.355 257.664C190.758 257.664 191.896 258.804 191.896 260.204C191.896 261.604 190.758 262.744 189.355 262.744C187.952 262.744 186.812 261.604 186.812 260.204C186.812 258.804 187.952 257.664 189.355 257.664Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M233.831 257.664C235.234 257.664 236.372 258.804 236.372 260.204C236.372 261.604 235.234 262.744 233.831 262.744C232.428 262.744 231.289 261.604 231.289 260.204C231.289 258.804 232.428 257.664 233.831 257.664Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M198.253 257.664C199.656 257.664 200.794 258.804 200.794 260.204C200.794 261.604 199.656 262.744 198.253 262.744C196.849 262.744 195.711 261.604 195.711 260.204C195.711 258.804 196.849 257.664 198.253 257.664Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M242.729 257.664C244.132 257.664 245.27 258.804 245.27 260.204C245.27 261.604 244.132 262.744 242.729 262.744C241.326 262.744 240.188 261.604 240.188 260.204C240.188 258.804 241.326 257.664 242.729 257.664Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M207.151 257.664C208.554 257.664 209.693 258.804 209.693 260.204C209.693 261.604 208.554 262.744 207.151 262.744C205.748 262.744 204.609 261.604 204.609 260.204C204.609 258.804 205.748 257.664 207.151 257.664Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M172.62 257.57C174.023 257.57 175.161 258.71 175.161 260.11C175.161 261.51 174.023 262.651 172.62 262.651C171.217 262.651 170.078 261.51 170.078 260.11C170.078 258.71 171.217 257.57 172.62 257.57Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M216.042 257.664C217.445 257.664 218.583 258.804 218.583 260.204C218.583 261.604 217.445 262.744 216.042 262.744C214.638 262.744 213.5 261.604 213.5 260.204C213.5 258.804 214.638 257.664 216.042 257.664Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M180.464 257.664C181.867 257.664 183.005 258.804 183.005 260.204C183.005 261.604 181.867 262.744 180.464 262.744C179.06 262.744 177.922 261.604 177.922 260.204C177.922 258.804 179.06 257.664 180.464 257.664Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M224.94 257.664C226.343 257.664 227.482 258.804 227.482 260.204C227.482 261.604 226.343 262.744 224.94 262.744C223.537 262.744 222.398 261.604 222.398 260.204C222.398 258.804 223.537 257.664 224.94 257.664Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M189.355 266.578C190.758 266.578 191.896 267.718 191.896 269.118C191.896 270.518 190.758 271.658 189.355 271.658C187.952 271.658 186.812 270.518 186.812 269.118C186.812 267.718 187.952 266.578 189.355 266.578Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M233.831 266.578C235.234 266.578 236.372 267.718 236.372 269.118C236.372 270.518 235.234 271.658 233.831 271.658C232.428 271.658 231.289 270.518 231.289 269.118C231.289 267.718 232.428 266.578 233.831 266.578Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M198.253 266.578C199.656 266.578 200.794 267.718 200.794 269.118C200.794 270.518 199.656 271.658 198.253 271.658C196.849 271.658 195.711 270.518 195.711 269.118C195.711 267.718 196.849 266.578 198.253 266.578Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M242.729 266.578C244.132 266.578 245.27 267.718 245.27 269.118C245.27 270.518 244.132 271.658 242.729 271.658C241.326 271.658 240.188 270.518 240.188 269.118C240.188 267.718 241.326 266.578 242.729 266.578Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M207.151 266.578C208.554 266.578 209.693 267.718 209.693 269.118C209.693 270.518 208.554 271.658 207.151 271.658C205.748 271.658 204.609 270.518 204.609 269.118C204.609 267.718 205.748 266.578 207.151 266.578Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M216.042 266.578C217.445 266.578 218.583 267.718 218.583 269.118C218.583 270.518 217.445 271.658 216.042 271.658C214.638 271.658 213.5 270.518 213.5 269.118C213.5 267.718 214.638 266.578 216.042 266.578Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M180.464 266.578C181.867 266.578 183.005 267.718 183.005 269.118C183.005 270.518 181.867 271.658 180.464 271.658C179.06 271.658 177.922 270.518 177.922 269.118C177.922 267.718 179.06 266.578 180.464 266.578Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M224.94 266.578C226.343 266.578 227.482 267.718 227.482 269.118C227.482 270.518 226.343 271.658 224.94 271.658C223.537 271.658 222.398 270.518 222.398 269.118C222.398 267.718 223.537 266.578 224.94 266.578Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M189.862 274.766C191.265 274.766 192.404 275.906 192.404 277.306C192.404 278.706 191.265 279.846 189.862 279.846C188.459 279.846 187.32 278.706 187.32 277.306C187.32 275.906 188.459 274.766 189.862 274.766Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M233.831 275.484C235.234 275.484 236.372 276.625 236.372 278.025C236.372 279.425 235.234 280.565 233.831 280.565C232.428 280.565 231.289 279.425 231.289 278.025C231.289 276.625 232.428 275.484 233.831 275.484Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M198.253 275.484C199.656 275.484 200.794 276.625 200.794 278.025C200.794 279.425 199.656 280.565 198.253 280.565C196.849 280.565 195.711 279.425 195.711 278.025C195.711 276.625 196.849 275.484 198.253 275.484Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M242.729 275.484C244.132 275.484 245.27 276.625 245.27 278.025C245.27 279.425 244.132 280.565 242.729 280.565C241.326 280.565 240.188 279.425 240.188 278.025C240.188 276.625 241.326 275.484 242.729 275.484Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M207.151 275.484C208.554 275.484 209.693 276.625 209.693 278.025C209.693 279.425 208.554 280.565 207.151 280.565C205.748 280.565 204.609 279.425 204.609 278.025C204.609 276.625 205.748 275.484 207.151 275.484Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M216.042 275.484C217.445 275.484 218.583 276.625 218.583 278.025C218.583 279.425 217.445 280.565 216.042 280.565C214.638 280.565 213.5 279.425 213.5 278.025C213.5 276.625 214.638 275.484 216.042 275.484Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M224.94 275.484C226.343 275.484 227.482 276.625 227.482 278.025C227.482 279.425 226.343 280.565 224.94 280.565C223.537 280.565 222.398 279.425 222.398 278.025C222.398 276.625 223.537 275.484 224.94 275.484Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M233.831 284.391C235.234 284.391 236.372 285.531 236.372 286.931C236.372 288.331 235.234 289.471 233.831 289.471C232.428 289.471 231.289 288.331 231.289 286.931C231.289 285.531 232.428 284.391 233.831 284.391Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M242.729 284.391C244.132 284.391 245.27 285.531 245.27 286.931C245.27 288.331 244.132 289.471 242.729 289.471C241.326 289.471 240.188 288.331 240.188 286.931C240.188 285.531 241.326 284.391 242.729 284.391Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M207.151 284.391C208.554 284.391 209.693 285.531 209.693 286.931C209.693 288.331 208.554 289.471 207.151 289.471C205.748 289.471 204.609 288.331 204.609 286.931C204.609 285.531 205.748 284.391 207.151 284.391Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M216.042 284.391C217.445 284.391 218.583 285.531 218.583 286.931C218.583 288.331 217.445 289.471 216.042 289.471C214.638 289.471 213.5 288.331 213.5 286.931C213.5 285.531 214.638 284.391 216.042 284.391Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M224.94 284.391C226.343 284.391 227.482 285.531 227.482 286.931C227.482 288.331 226.343 289.471 224.94 289.471C223.537 289.471 222.398 288.331 222.398 286.931C222.398 285.531 223.537 284.391 224.94 284.391Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M233.831 293.305C235.234 293.305 236.372 294.445 236.372 295.845C236.372 297.245 235.234 298.385 233.831 298.385C232.428 298.385 231.289 297.245 231.289 295.845C231.289 294.445 232.428 293.305 233.831 293.305Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M242.729 293.305C244.132 293.305 245.27 294.445 245.27 295.845C245.27 297.245 244.132 298.385 242.729 298.385C241.326 298.385 240.188 297.245 240.188 295.845C240.188 294.445 241.326 293.305 242.729 293.305Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M213.737 293.766C215.14 293.766 216.279 294.906 216.279 296.306C216.279 297.706 215.14 298.846 213.737 298.846C212.334 298.846 211.195 297.706 211.195 296.306C211.195 294.906 212.334 293.766 213.737 293.766Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M224.94 293.305C226.343 293.305 227.482 294.445 227.482 295.845C227.482 297.245 226.343 298.385 224.94 298.385C223.537 298.385 222.398 297.245 222.398 295.845C222.398 294.445 223.537 293.305 224.94 293.305Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M217.862 302.211C219.265 302.211 220.404 303.351 220.404 304.751C220.404 306.151 219.265 307.291 217.862 307.291C216.459 307.291 215.32 306.151 215.32 304.751C215.32 303.351 216.459 302.211 217.862 302.211Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
      </g>
      <path fill-rule="evenodd" clip-rule="evenodd"
        d="M825.19 248.359C826.593 248.359 827.732 249.5 827.732 250.9C827.732 252.3 826.593 253.44 825.19 253.44C823.787 253.44 822.648 252.3 822.648 250.9C822.648 249.5 823.787 248.359 825.19 248.359Z"
        class="fill-[#B8B7B7]" />
      <g id="papua" :class="[
        'group cursor-pointer transition-colors hover:fill-secondary',
        activeRegion === 'papua' ? 'fill-secondary' : 'fill-[#B8B7B7]'
      ]" @mouseenter="handleClick($event, 'papua')" @click="handleClick($event, 'papua')">
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M816.104 151.828C817.507 151.828 818.646 152.968 818.646 154.368C818.646 155.768 817.507 156.908 816.104 156.908C814.701 156.908 813.562 155.768 813.562 154.368C813.562 152.968 814.701 151.828 816.104 151.828Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M820.956 159.672C822.359 159.672 823.497 160.812 823.497 162.212C823.497 163.612 822.359 164.752 820.956 164.752C819.553 164.752 818.414 163.612 818.414 162.212C818.414 160.812 819.553 159.672 820.956 159.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M826.675 150.766C828.078 150.766 829.216 151.906 829.216 153.306C829.216 154.706 828.078 155.846 826.675 155.846C825.271 155.846 824.133 154.706 824.133 153.306C824.133 151.906 825.271 150.766 826.675 150.766Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M834.354 150.766C835.757 150.766 836.896 151.906 836.896 153.306C836.896 154.706 835.757 155.846 834.354 155.846C832.951 155.846 831.812 154.706 831.812 153.306C831.812 151.906 832.951 150.766 834.354 150.766Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M856.542 168.586C857.945 168.586 859.083 169.726 859.083 171.126C859.083 172.526 857.945 173.666 856.542 173.666C855.138 173.666 854 172.526 854 171.126C854 169.726 855.138 168.586 856.542 168.586Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M822.401 171.516C823.804 171.516 824.943 172.656 824.943 174.056C824.943 175.456 823.804 176.596 822.401 176.596C820.998 176.596 819.859 175.456 819.859 174.056C819.859 172.656 820.998 171.516 822.401 171.516Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M847.643 168.586C849.047 168.586 850.185 169.726 850.185 171.126C850.185 172.526 849.047 173.666 847.643 173.666C846.24 173.666 845.102 172.526 845.102 171.126C845.102 169.726 846.24 168.586 847.643 168.586Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M856.542 177.492C857.945 177.492 859.083 178.632 859.083 180.032C859.083 181.432 857.945 182.572 856.542 182.572C855.138 182.572 854 181.432 854 180.032C854 178.632 855.138 177.492 856.542 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M829.854 177.492C831.257 177.492 832.396 178.632 832.396 180.032C832.396 181.432 831.257 182.572 829.854 182.572C828.451 182.572 827.312 181.432 827.312 180.032C827.312 178.632 828.451 177.492 829.854 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M839.612 178.289C841.015 178.289 842.154 179.429 842.154 180.829C842.154 182.229 841.015 183.369 839.612 183.369C838.209 183.369 837.07 182.229 837.07 180.829C837.07 179.429 838.209 178.289 839.612 178.289Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M847.643 177.492C849.047 177.492 850.185 178.632 850.185 180.032C850.185 181.432 849.047 182.572 847.643 182.572C846.24 182.572 845.102 181.432 845.102 180.032C845.102 178.632 846.24 177.492 847.643 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M856.542 186.398C857.945 186.398 859.083 187.539 859.083 188.939C859.083 190.339 857.945 191.479 856.542 191.479C855.138 191.479 854 190.339 854 188.939C854 187.539 855.138 186.398 856.542 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M837.893 185.344C839.296 185.344 840.435 186.484 840.435 187.884C840.435 189.284 839.296 190.424 837.893 190.424C836.49 190.424 835.352 189.284 835.352 187.884C835.352 186.484 836.49 185.344 837.893 185.344Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M847.643 186.398C849.047 186.398 850.185 187.539 850.185 188.939C850.185 190.339 849.047 191.479 847.643 191.479C846.24 191.479 845.102 190.339 845.102 188.939C845.102 187.539 846.24 186.398 847.643 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M856.542 195.312C857.945 195.312 859.083 196.454 859.083 197.854C859.083 199.254 857.945 200.394 856.542 200.394C855.138 200.394 854 199.254 854 197.854C854 196.454 855.138 195.312 856.542 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M857.112 222.039C858.515 222.039 859.654 223.179 859.654 224.579C859.654 225.979 858.515 227.119 857.112 227.119C855.709 227.119 854.57 225.979 854.57 224.579C854.57 223.179 855.709 222.039 857.112 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M868.862 295.258C870.265 295.258 871.404 296.398 871.404 297.798C871.404 299.198 870.265 300.338 868.862 300.338C867.459 300.338 866.32 299.198 866.32 297.798C866.32 296.398 867.459 295.258 868.862 295.258Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M910.518 293.305C911.922 293.305 913.06 294.445 913.06 295.845C913.06 297.245 911.922 298.385 910.518 298.385C909.115 298.385 907.977 297.245 907.977 295.845C907.977 294.445 909.115 293.305 910.518 293.305Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M877.846 288.93C879.25 288.93 880.388 290.07 880.388 291.47C880.388 292.87 879.25 294.01 877.846 294.01C876.443 294.01 875.305 292.87 875.305 291.47C875.305 290.07 876.443 288.93 877.846 288.93Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M869.112 304.508C870.515 304.508 871.654 305.648 871.654 307.048C871.654 308.448 870.515 309.588 869.112 309.588C867.709 309.588 866.57 308.448 866.57 307.048C866.57 305.648 867.709 304.508 869.112 304.508Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M909.917 302.211C911.32 302.211 912.458 303.351 912.458 304.751C912.458 306.151 911.32 307.291 909.917 307.291C908.513 307.291 907.375 306.151 907.375 304.751C907.375 303.351 908.513 302.211 909.917 302.211Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M901.018 311.125C902.421 311.125 903.56 312.265 903.56 313.665C903.56 315.065 902.421 316.205 901.018 316.205C899.615 316.205 898.477 315.065 898.477 313.665C898.477 312.265 899.615 311.125 901.018 311.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M909.917 311.125C911.32 311.125 912.458 312.265 912.458 313.665C912.458 315.065 911.32 316.205 909.917 316.205C908.513 316.205 907.375 315.065 907.375 313.665C907.375 312.265 908.513 311.125 909.917 311.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M901.018 320.031C902.421 320.031 903.56 321.171 903.56 322.571C903.56 323.971 902.421 325.112 901.018 325.112C899.615 325.112 898.477 323.971 898.477 322.571C898.477 321.171 899.615 320.031 901.018 320.031Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M909.948 319.406C911.351 319.406 912.49 320.546 912.49 321.946C912.49 323.346 911.351 324.487 909.948 324.487C908.545 324.487 907.406 323.346 907.406 321.946C907.406 320.546 908.545 319.406 909.948 319.406Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M901.018 328.938C902.421 328.938 903.56 330.078 903.56 331.478C903.56 332.878 902.421 334.018 901.018 334.018C899.615 334.018 898.477 332.878 898.477 331.478C898.477 330.078 899.615 328.938 901.018 328.938Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M865.44 159.672C866.843 159.672 867.982 160.812 867.982 162.212C867.982 163.612 866.843 164.752 865.44 164.752C864.037 164.752 862.898 163.612 862.898 162.212C862.898 160.812 864.037 159.672 865.44 159.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M874.331 159.672C875.734 159.672 876.872 160.812 876.872 162.212C876.872 163.612 875.734 164.752 874.331 164.752C872.928 164.752 871.789 163.612 871.789 162.212C871.789 160.812 872.928 159.672 874.331 159.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M865.44 168.586C866.843 168.586 867.982 169.726 867.982 171.126C867.982 172.526 866.843 173.666 865.44 173.666C864.037 173.666 862.898 172.526 862.898 171.126C862.898 169.726 864.037 168.586 865.44 168.586Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M874.331 168.586C875.734 168.586 876.872 169.726 876.872 171.126C876.872 172.526 875.734 173.666 874.331 173.666C872.928 173.666 871.789 172.526 871.789 171.126C871.789 169.726 872.928 168.586 874.331 168.586Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M883.229 168.586C884.632 168.586 885.771 169.726 885.771 171.126C885.771 172.526 884.632 173.666 883.229 173.666C881.826 173.666 880.688 172.526 880.688 171.126C880.688 169.726 881.826 168.586 883.229 168.586Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M901.018 177.492C902.421 177.492 903.56 178.632 903.56 180.032C903.56 181.432 902.421 182.572 901.018 182.572C899.615 182.572 898.477 181.432 898.477 180.032C898.477 178.632 899.615 177.492 901.018 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M865.44 177.492C866.843 177.492 867.982 178.632 867.982 180.032C867.982 181.432 866.843 182.572 865.44 182.572C864.037 182.572 862.898 181.432 862.898 180.032C862.898 178.632 864.037 177.492 865.44 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M874.331 177.492C875.734 177.492 876.872 178.632 876.872 180.032C876.872 181.432 875.734 182.572 874.331 182.572C872.928 182.572 871.789 181.432 871.789 180.032C871.789 178.632 872.928 177.492 874.331 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M883.229 177.492C884.632 177.492 885.771 178.632 885.771 180.032C885.771 181.432 884.632 182.572 883.229 182.572C881.826 182.572 880.688 181.432 880.688 180.032C880.688 178.632 881.826 177.492 883.229 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M892.128 177.492C893.531 177.492 894.669 178.632 894.669 180.032C894.669 181.432 893.531 182.572 892.128 182.572C890.724 182.572 889.586 181.432 889.586 180.032C889.586 178.632 890.724 177.492 892.128 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M901.018 186.398C902.421 186.398 903.56 187.539 903.56 188.939C903.56 190.339 902.421 191.479 901.018 191.479C899.615 191.479 898.477 190.339 898.477 188.939C898.477 187.539 899.615 186.398 901.018 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M865.44 186.398C866.843 186.398 867.982 187.539 867.982 188.939C867.982 190.339 866.843 191.479 865.44 191.479C864.037 191.479 862.898 190.339 862.898 188.939C862.898 187.539 864.037 186.398 865.44 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M874.331 186.398C875.734 186.398 876.872 187.539 876.872 188.939C876.872 190.339 875.734 191.479 874.331 191.479C872.928 191.479 871.789 190.339 871.789 188.939C871.789 187.539 872.928 186.398 874.331 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M883.229 186.398C884.632 186.398 885.771 187.539 885.771 188.939C885.771 190.339 884.632 191.479 883.229 191.479C881.826 191.479 880.688 190.339 880.688 188.939C880.688 187.539 881.826 186.398 883.229 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M892.128 186.398C893.531 186.398 894.669 187.539 894.669 188.939C894.669 190.339 893.531 191.479 892.128 191.479C890.724 191.479 889.586 190.339 889.586 188.939C889.586 187.539 890.724 186.398 892.128 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M901.018 195.312C902.421 195.312 903.56 196.454 903.56 197.854C903.56 199.254 902.421 200.394 901.018 200.394C899.615 200.394 898.477 199.254 898.477 197.854C898.477 196.454 899.615 195.312 901.018 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M865.44 195.312C866.843 195.312 867.982 196.454 867.982 197.854C867.982 199.254 866.843 200.394 865.44 200.394C864.037 200.394 862.898 199.254 862.898 197.854C862.898 196.454 864.037 195.312 865.44 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M874.331 195.312C875.734 195.312 876.872 196.454 876.872 197.854C876.872 199.254 875.734 200.394 874.331 200.394C872.928 200.394 871.789 199.254 871.789 197.854C871.789 196.454 872.928 195.312 874.331 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M883.229 195.312C884.632 195.312 885.771 196.454 885.771 197.854C885.771 199.254 884.632 200.394 883.229 200.394C881.826 200.394 880.688 199.254 880.688 197.854C880.688 196.454 881.826 195.312 883.229 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M892.128 195.312C893.531 195.312 894.669 196.454 894.669 197.854C894.669 199.254 893.531 200.394 892.128 200.394C890.724 200.394 889.586 199.254 889.586 197.854C889.586 196.454 890.724 195.312 892.128 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M901.018 204.219C902.421 204.219 903.56 205.359 903.56 206.759C903.56 208.159 902.421 209.299 901.018 209.299C899.615 209.299 898.477 208.159 898.477 206.759C898.477 205.359 899.615 204.219 901.018 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M865.44 204.219C866.843 204.219 867.982 205.359 867.982 206.759C867.982 208.159 866.843 209.299 865.44 209.299C864.037 209.299 862.898 208.159 862.898 206.759C862.898 205.359 864.037 204.219 865.44 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M874.331 204.219C875.734 204.219 876.872 205.359 876.872 206.759C876.872 208.159 875.734 209.299 874.331 209.299C872.928 209.299 871.789 208.159 871.789 206.759C871.789 205.359 872.928 204.219 874.331 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M883.229 204.219C884.632 204.219 885.771 205.359 885.771 206.759C885.771 208.159 884.632 209.299 883.229 209.299C881.826 209.299 880.688 208.159 880.688 206.759C880.688 205.359 881.826 204.219 883.229 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M892.128 204.219C893.531 204.219 894.669 205.359 894.669 206.759C894.669 208.159 893.531 209.299 892.128 209.299C890.724 209.299 889.586 208.159 889.586 206.759C889.586 205.359 890.724 204.219 892.128 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M901.018 213.125C902.421 213.125 903.56 214.265 903.56 215.665C903.56 217.065 902.421 218.205 901.018 218.205C899.615 218.205 898.477 217.065 898.477 215.665C898.477 214.265 899.615 213.125 901.018 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M883.229 214.117C884.632 214.117 885.771 215.257 885.771 216.657C885.771 218.057 884.632 219.197 883.229 219.197C881.826 219.197 880.688 218.057 880.688 216.657C880.688 215.257 881.826 214.117 883.229 214.117Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M901.018 222.039C902.421 222.039 903.56 223.179 903.56 224.579C903.56 225.979 902.421 227.119 901.018 227.119C899.615 227.119 898.477 225.979 898.477 224.579C898.477 223.179 899.615 222.039 901.018 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M865.44 222.039C866.843 222.039 867.982 223.179 867.982 224.579C867.982 225.979 866.843 227.119 865.44 227.119C864.037 227.119 862.898 225.979 862.898 224.579C862.898 223.179 864.037 222.039 865.44 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M909.917 222.039C911.32 222.039 912.458 223.179 912.458 224.579C912.458 225.979 911.32 227.119 909.917 227.119C908.513 227.119 907.375 225.979 907.375 224.579C907.375 223.179 908.513 222.039 909.917 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M874.331 222.039C875.734 222.039 876.872 223.179 876.872 224.579C876.872 225.979 875.734 227.119 874.331 227.119C872.928 227.119 871.789 225.979 871.789 224.579C871.789 223.179 872.928 222.039 874.331 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M883.229 222.039C884.632 222.039 885.771 223.179 885.771 224.579C885.771 225.979 884.632 227.119 883.229 227.119C881.826 227.119 880.688 225.979 880.688 224.579C880.688 223.179 881.826 222.039 883.229 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M892.128 222.039C893.531 222.039 894.669 223.179 894.669 224.579C894.669 225.979 893.531 227.119 892.128 227.119C890.724 227.119 889.586 225.979 889.586 224.579C889.586 223.179 890.724 222.039 892.128 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M901.018 230.945C902.421 230.945 903.56 232.085 903.56 233.485C903.56 234.885 902.421 236.026 901.018 236.026C899.615 236.026 898.477 234.885 898.477 233.485C898.477 232.085 899.615 230.945 901.018 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M909.917 230.945C911.32 230.945 912.458 232.085 912.458 233.485C912.458 234.885 911.32 236.026 909.917 236.026C908.513 236.026 907.375 234.885 907.375 233.485C907.375 232.085 908.513 230.945 909.917 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M874.331 230.945C875.734 230.945 876.872 232.085 876.872 233.485C876.872 234.885 875.734 236.026 874.331 236.026C872.928 236.026 871.789 234.885 871.789 233.485C871.789 232.085 872.928 230.945 874.331 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M918.12 230.945C919.523 230.945 920.662 232.085 920.662 233.485C920.662 234.885 919.523 236.026 918.12 236.026C916.717 236.026 915.578 234.885 915.578 233.485C915.578 232.085 916.717 230.945 918.12 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M883.229 230.945C884.632 230.945 885.771 232.085 885.771 233.485C885.771 234.885 884.632 236.026 883.229 236.026C881.826 236.026 880.688 234.885 880.688 233.485C880.688 232.085 881.826 230.945 883.229 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M892.128 230.945C893.531 230.945 894.669 232.085 894.669 233.485C894.669 234.885 893.531 236.026 892.128 236.026C890.724 236.026 889.586 234.885 889.586 233.485C889.586 232.085 890.724 230.945 892.128 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M901.018 239.859C902.421 239.859 903.56 241 903.56 242.4C903.56 243.8 902.421 244.94 901.018 244.94C899.615 244.94 898.477 243.8 898.477 242.4C898.477 241 899.615 239.859 901.018 239.859Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M909.917 239.859C911.32 239.859 912.458 241 912.458 242.4C912.458 243.8 911.32 244.94 909.917 244.94C908.513 244.94 907.375 243.8 907.375 242.4C907.375 241 908.513 239.859 909.917 239.859Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M918.815 239.859C920.218 239.859 921.357 241 921.357 242.4C921.357 243.8 920.218 244.94 918.815 244.94C917.412 244.94 916.273 243.8 916.273 242.4C916.273 241 917.412 239.859 918.815 239.859Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M883.229 239.859C884.632 239.859 885.771 241 885.771 242.4C885.771 243.8 884.632 244.94 883.229 244.94C881.826 244.94 880.688 243.8 880.688 242.4C880.688 241 881.826 239.859 883.229 239.859Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M927.714 239.859C929.117 239.859 930.255 241 930.255 242.4C930.255 243.8 929.117 244.94 927.714 244.94C926.31 244.94 925.172 243.8 925.172 242.4C925.172 241 926.31 239.859 927.714 239.859Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M902.284 247.695C903.687 247.695 904.826 248.835 904.826 250.235C904.826 251.635 903.687 252.776 902.284 252.776C900.881 252.776 899.742 251.635 899.742 250.235C899.742 248.835 900.881 247.695 902.284 247.695Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M909.917 248.758C911.32 248.758 912.458 249.898 912.458 251.298C912.458 252.698 911.32 253.838 909.917 253.838C908.513 253.838 907.375 252.698 907.375 251.298C907.375 249.898 908.513 248.758 909.917 248.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M874.331 248.758C875.734 248.758 876.872 249.898 876.872 251.298C876.872 252.698 875.734 253.838 874.331 253.838C872.928 253.838 871.789 252.698 871.789 251.298C871.789 249.898 872.928 248.758 874.331 248.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M918.815 248.758C920.218 248.758 921.357 249.898 921.357 251.298C921.357 252.698 920.218 253.838 918.815 253.838C917.412 253.838 916.273 252.698 916.273 251.298C916.273 249.898 917.412 248.758 918.815 248.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M883.229 248.758C884.632 248.758 885.771 249.898 885.771 251.298C885.771 252.698 884.632 253.838 883.229 253.838C881.826 253.838 880.688 252.698 880.688 251.298C880.688 249.898 881.826 248.758 883.229 248.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M927.714 248.758C929.117 248.758 930.255 249.898 930.255 251.298C930.255 252.698 929.117 253.838 927.714 253.838C926.31 253.838 925.172 252.698 925.172 251.298C925.172 249.898 926.31 248.758 927.714 248.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M877.706 256.18C879.109 256.18 880.247 257.32 880.247 258.72C880.247 260.12 879.109 261.26 877.706 261.26C876.303 261.26 875.164 260.12 875.164 258.72C875.164 257.32 876.303 256.18 877.706 256.18Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M918.815 257.672C920.218 257.672 921.357 258.812 921.357 260.212C921.357 261.612 920.218 262.752 918.815 262.752C917.412 262.752 916.273 261.612 916.273 260.212C916.273 258.812 917.412 257.672 918.815 257.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M927.714 257.672C929.117 257.672 930.255 258.812 930.255 260.212C930.255 261.612 929.117 262.752 927.714 262.752C926.31 262.752 925.172 261.612 925.172 260.212C925.172 258.812 926.31 257.672 927.714 257.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M927.745 265.086C929.148 265.086 930.286 266.226 930.286 267.626C930.286 269.026 929.148 270.166 927.745 270.166C926.342 270.166 925.203 269.026 925.203 267.626C925.203 266.226 926.342 265.086 927.745 265.086Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M942.518 169.578C943.921 169.578 945.06 170.718 945.06 172.118C945.06 173.518 943.921 174.658 942.518 174.658C941.115 174.658 939.977 173.518 939.977 172.118C939.977 170.718 941.115 169.578 942.518 169.578Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M934.19 165.445C935.593 165.445 936.732 166.585 936.732 167.985C936.732 169.385 935.593 170.526 934.19 170.526C932.787 170.526 931.648 169.385 931.648 167.985C931.648 166.585 932.787 165.445 934.19 165.445Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M947.518 176.727C948.922 176.727 950.06 177.867 950.06 179.267C950.06 180.667 948.922 181.807 947.518 181.807C946.115 181.807 944.977 180.667 944.977 179.267C944.977 177.867 946.115 176.727 947.518 176.727Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M992.706 188.922C994.109 188.922 995.247 190.062 995.247 191.462C995.247 192.862 994.109 194.002 992.706 194.002C991.302 194.002 990.164 192.862 990.164 191.462C990.164 190.062 991.302 188.922 992.706 188.922Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M945.753 193.734C947.156 193.734 948.294 194.875 948.294 196.275C948.294 197.675 947.156 198.815 945.753 198.815C944.349 198.815 943.211 197.675 943.211 196.275C943.211 194.875 944.349 193.734 945.753 193.734Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M989.979 195.312C991.382 195.312 992.521 196.454 992.521 197.854C992.521 199.254 991.382 200.394 989.979 200.394C988.576 200.394 987.438 199.254 987.438 197.854C987.438 196.454 988.576 195.312 989.979 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M954.401 195.312C955.804 195.312 956.943 196.454 956.943 197.854C956.943 199.254 955.804 200.394 954.401 200.394C952.998 200.394 951.859 199.254 951.859 197.854C951.859 196.454 952.998 195.312 954.401 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M998.878 195.312C1000.28 195.312 1001.42 196.454 1001.42 197.854C1001.42 199.254 1000.28 200.394 998.878 200.394C997.474 200.394 996.336 199.254 996.336 197.854C996.336 196.454 997.474 195.312 998.878 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M963.55 194.539C964.953 194.539 966.091 195.679 966.091 197.079C966.091 198.479 964.953 199.619 963.55 199.619C962.146 199.619 961.008 198.479 961.008 197.079C961.008 195.679 962.146 194.539 963.55 194.539Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M938.925 191.664C940.328 191.664 941.466 192.804 941.466 194.204C941.466 195.604 940.328 196.744 938.925 196.744C937.521 196.744 936.383 195.604 936.383 194.204C936.383 192.804 937.521 191.664 938.925 191.664Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M981.089 195.312C982.492 195.312 983.63 196.454 983.63 197.854C983.63 199.254 982.492 200.394 981.089 200.394C979.685 200.394 978.547 199.254 978.547 197.854C978.547 196.454 979.685 195.312 981.089 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M989.979 204.219C991.382 204.219 992.521 205.359 992.521 206.759C992.521 208.159 991.382 209.299 989.979 209.299C988.576 209.299 987.438 208.159 987.438 206.759C987.438 205.359 988.576 204.219 989.979 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M998.878 204.219C1000.28 204.219 1001.42 205.359 1001.42 206.759C1001.42 208.159 1000.28 209.299 998.878 209.299C997.474 209.299 996.336 208.159 996.336 206.759C996.336 205.359 997.474 204.219 998.878 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1007.78 204.219C1009.18 204.219 1010.32 205.359 1010.32 206.759C1010.32 208.159 1009.18 209.299 1007.78 209.299C1006.37 209.299 1005.23 208.159 1005.23 206.759C1005.23 205.359 1006.37 204.219 1007.78 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M971.854 205.547C973.257 205.547 974.396 206.687 974.396 208.087C974.396 209.487 973.257 210.627 971.854 210.627C970.451 210.627 969.312 209.487 969.312 208.087C969.312 206.687 970.451 205.547 971.854 205.547Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1016.67 204.219C1018.07 204.219 1019.21 205.359 1019.21 206.759C1019.21 208.159 1018.07 209.299 1016.67 209.299C1015.26 209.299 1014.12 208.159 1014.12 206.759C1014.12 205.359 1015.26 204.219 1016.67 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M981.089 204.219C982.492 204.219 983.63 205.359 983.63 206.759C983.63 208.159 982.492 209.299 981.089 209.299C979.685 209.299 978.547 208.159 978.547 206.759C978.547 205.359 979.685 204.219 981.089 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M989.979 213.125C991.382 213.125 992.521 214.265 992.521 215.665C992.521 217.065 991.382 218.205 989.979 218.205C988.576 218.205 987.438 217.065 987.438 215.665C987.438 214.265 988.576 213.125 989.979 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1034.46 213.125C1035.87 213.125 1037.01 214.265 1037.01 215.665C1037.01 217.065 1035.87 218.205 1034.46 218.205C1033.06 218.205 1031.92 217.065 1031.92 215.665C1031.92 214.265 1033.06 213.125 1034.46 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M955.721 213.125C957.125 213.125 958.263 214.265 958.263 215.665C958.263 217.065 957.125 218.205 955.721 218.205C954.318 218.205 953.18 217.065 953.18 215.665C953.18 214.265 954.318 213.125 955.721 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M998.878 213.125C1000.28 213.125 1001.42 214.265 1001.42 215.665C1001.42 217.065 1000.28 218.205 998.878 218.205C997.474 218.205 996.336 217.065 996.336 215.665C996.336 214.265 997.474 213.125 998.878 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M963.292 213.125C964.695 213.125 965.833 214.265 965.833 215.665C965.833 217.065 964.695 218.205 963.292 218.205C961.888 218.205 960.75 217.065 960.75 215.665C960.75 214.265 961.888 213.125 963.292 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1007.78 213.125C1009.18 213.125 1010.32 214.265 1010.32 215.665C1010.32 217.065 1009.18 218.205 1007.78 218.205C1006.37 218.205 1005.23 217.065 1005.23 215.665C1005.23 214.265 1006.37 213.125 1007.78 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M972.19 213.125C973.593 213.125 974.732 214.265 974.732 215.665C974.732 217.065 973.593 218.205 972.19 218.205C970.787 218.205 969.648 217.065 969.648 215.665C969.648 214.265 970.787 213.125 972.19 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1016.67 213.125C1018.07 213.125 1019.21 214.265 1019.21 215.665C1019.21 217.065 1018.07 218.205 1016.67 218.205C1015.26 218.205 1014.12 217.065 1014.12 215.665C1014.12 214.265 1015.26 213.125 1016.67 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M981.089 213.125C982.492 213.125 983.63 214.265 983.63 215.665C983.63 217.065 982.492 218.205 981.089 218.205C979.685 218.205 978.547 217.065 978.547 215.665C978.547 214.265 979.685 213.125 981.089 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1025.57 213.125C1026.97 213.125 1028.11 214.265 1028.11 215.665C1028.11 217.065 1026.97 218.205 1025.57 218.205C1024.16 218.205 1023.02 217.065 1023.02 215.665C1023.02 214.265 1024.16 213.125 1025.57 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M989.979 222.039C991.382 222.039 992.521 223.179 992.521 224.579C992.521 225.979 991.382 227.119 989.979 227.119C988.576 227.119 987.438 225.979 987.438 224.579C987.438 223.179 988.576 222.039 989.979 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1034.46 222.039C1035.87 222.039 1037.01 223.179 1037.01 224.579C1037.01 225.979 1035.87 227.119 1034.46 227.119C1033.06 227.119 1031.92 225.979 1031.92 224.579C1031.92 223.179 1033.06 222.039 1034.46 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M954.401 222.039C955.804 222.039 956.943 223.179 956.943 224.579C956.943 225.979 955.804 227.119 954.401 227.119C952.998 227.119 951.859 225.979 951.859 224.579C951.859 223.179 952.998 222.039 954.401 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M998.878 222.039C1000.28 222.039 1001.42 223.179 1001.42 224.579C1001.42 225.979 1000.28 227.119 998.878 227.119C997.474 227.119 996.336 225.979 996.336 224.579C996.336 223.179 997.474 222.039 998.878 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M963.292 222.039C964.695 222.039 965.833 223.179 965.833 224.579C965.833 225.979 964.695 227.119 963.292 227.119C961.888 227.119 960.75 225.979 960.75 224.579C960.75 223.179 961.888 222.039 963.292 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1007.78 222.039C1009.18 222.039 1010.32 223.179 1010.32 224.579C1010.32 225.979 1009.18 227.119 1007.78 227.119C1006.37 227.119 1005.23 225.979 1005.23 224.579C1005.23 223.179 1006.37 222.039 1007.78 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M972.19 222.039C973.593 222.039 974.732 223.179 974.732 224.579C974.732 225.979 973.593 227.119 972.19 227.119C970.787 227.119 969.648 225.979 969.648 224.579C969.648 223.179 970.787 222.039 972.19 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1016.67 222.039C1018.07 222.039 1019.21 223.179 1019.21 224.579C1019.21 225.979 1018.07 227.119 1016.67 227.119C1015.26 227.119 1014.12 225.979 1014.12 224.579C1014.12 223.179 1015.26 222.039 1016.67 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M981.089 222.039C982.492 222.039 983.63 223.179 983.63 224.579C983.63 225.979 982.492 227.119 981.089 227.119C979.685 227.119 978.547 225.979 978.547 224.579C978.547 223.179 979.685 222.039 981.089 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1025.57 222.039C1026.97 222.039 1028.11 223.179 1028.11 224.579C1028.11 225.979 1026.97 227.119 1025.57 227.119C1024.16 227.119 1023.02 225.979 1023.02 224.579C1023.02 223.179 1024.16 222.039 1025.57 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M945.503 230.945C946.906 230.945 948.044 232.085 948.044 233.485C948.044 234.885 946.906 236.026 945.503 236.026C944.099 236.026 942.961 234.885 942.961 233.485C942.961 232.085 944.099 230.945 945.503 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M989.979 230.945C991.382 230.945 992.521 232.085 992.521 233.485C992.521 234.885 991.382 236.026 989.979 236.026C988.576 236.026 987.438 234.885 987.438 233.485C987.438 232.085 988.576 230.945 989.979 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1034.46 230.945C1035.87 230.945 1037.01 232.085 1037.01 233.485C1037.01 234.885 1035.87 236.026 1034.46 236.026C1033.06 236.026 1031.92 234.885 1031.92 233.485C1031.92 232.085 1033.06 230.945 1034.46 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M954.401 230.945C955.804 230.945 956.943 232.085 956.943 233.485C956.943 234.885 955.804 236.026 954.401 236.026C952.998 236.026 951.859 234.885 951.859 233.485C951.859 232.085 952.998 230.945 954.401 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M998.878 230.945C1000.28 230.945 1001.42 232.085 1001.42 233.485C1001.42 234.885 1000.28 236.026 998.878 236.026C997.474 236.026 996.336 234.885 996.336 233.485C996.336 232.085 997.474 230.945 998.878 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M963.292 230.945C964.695 230.945 965.833 232.085 965.833 233.485C965.833 234.885 964.695 236.026 963.292 236.026C961.888 236.026 960.75 234.885 960.75 233.485C960.75 232.085 961.888 230.945 963.292 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1007.78 230.945C1009.18 230.945 1010.32 232.085 1010.32 233.485C1010.32 234.885 1009.18 236.026 1007.78 236.026C1006.37 236.026 1005.23 234.885 1005.23 233.485C1005.23 232.085 1006.37 230.945 1007.78 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M972.19 230.945C973.593 230.945 974.732 232.085 974.732 233.485C974.732 234.885 973.593 236.026 972.19 236.026C970.787 236.026 969.648 234.885 969.648 233.485C969.648 232.085 970.787 230.945 972.19 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1016.67 230.945C1018.07 230.945 1019.21 232.085 1019.21 233.485C1019.21 234.885 1018.07 236.026 1016.67 236.026C1015.26 236.026 1014.12 234.885 1014.12 233.485C1014.12 232.085 1015.26 230.945 1016.67 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M981.089 230.945C982.492 230.945 983.63 232.085 983.63 233.485C983.63 234.885 982.492 236.026 981.089 236.026C979.685 236.026 978.547 234.885 978.547 233.485C978.547 232.085 979.685 230.945 981.089 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1025.57 230.945C1026.97 230.945 1028.11 232.085 1028.11 233.485C1028.11 234.885 1026.97 236.026 1025.57 236.026C1024.16 236.026 1023.02 234.885 1023.02 233.485C1023.02 232.085 1024.16 230.945 1025.57 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M945.503 239.859C946.906 239.859 948.044 241 948.044 242.4C948.044 243.8 946.906 244.94 945.503 244.94C944.099 244.94 942.961 243.8 942.961 242.4C942.961 241 944.099 239.859 945.503 239.859Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M989.979 239.859C991.382 239.859 992.521 241 992.521 242.4C992.521 243.8 991.382 244.94 989.979 244.94C988.576 244.94 987.438 243.8 987.438 242.4C987.438 241 988.576 239.859 989.979 239.859Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1034.46 239.859C1035.87 239.859 1037.01 241 1037.01 242.4C1037.01 243.8 1035.87 244.94 1034.46 244.94C1033.06 244.94 1031.92 243.8 1031.92 242.4C1031.92 241 1033.06 239.859 1034.46 239.859Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M954.401 239.859C955.804 239.859 956.943 241 956.943 242.4C956.943 243.8 955.804 244.94 954.401 244.94C952.998 244.94 951.859 243.8 951.859 242.4C951.859 241 952.998 239.859 954.401 239.859Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M998.878 239.859C1000.28 239.859 1001.42 241 1001.42 242.4C1001.42 243.8 1000.28 244.94 998.878 244.94C997.474 244.94 996.336 243.8 996.336 242.4C996.336 241 997.474 239.859 998.878 239.859Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M963.292 239.859C964.695 239.859 965.833 241 965.833 242.4C965.833 243.8 964.695 244.94 963.292 244.94C961.888 244.94 960.75 243.8 960.75 242.4C960.75 241 961.888 239.859 963.292 239.859Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1007.78 239.859C1009.18 239.859 1010.32 241 1010.32 242.4C1010.32 243.8 1009.18 244.94 1007.78 244.94C1006.37 244.94 1005.23 243.8 1005.23 242.4C1005.23 241 1006.37 239.859 1007.78 239.859Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M972.19 239.859C973.593 239.859 974.732 241 974.732 242.4C974.732 243.8 973.593 244.94 972.19 244.94C970.787 244.94 969.648 243.8 969.648 242.4C969.648 241 970.787 239.859 972.19 239.859Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1016.67 239.859C1018.07 239.859 1019.21 241 1019.21 242.4C1019.21 243.8 1018.07 244.94 1016.67 244.94C1015.26 244.94 1014.12 243.8 1014.12 242.4C1014.12 241 1015.26 239.859 1016.67 239.859Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M936.604 239.859C938.007 239.859 939.146 241 939.146 242.4C939.146 243.8 938.007 244.94 936.604 244.94C935.201 244.94 934.062 243.8 934.062 242.4C934.062 241 935.201 239.859 936.604 239.859Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M981.089 239.859C982.492 239.859 983.63 241 983.63 242.4C983.63 243.8 982.492 244.94 981.089 244.94C979.685 244.94 978.547 243.8 978.547 242.4C978.547 241 979.685 239.859 981.089 239.859Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1025.57 239.859C1026.97 239.859 1028.11 241 1028.11 242.4C1028.11 243.8 1026.97 244.94 1025.57 244.94C1024.16 244.94 1023.02 243.8 1023.02 242.4C1023.02 241 1024.16 239.859 1025.57 239.859Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M945.503 248.758C946.906 248.758 948.044 249.898 948.044 251.298C948.044 252.698 946.906 253.838 945.503 253.838C944.099 253.838 942.961 252.698 942.961 251.298C942.961 249.898 944.099 248.758 945.503 248.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M989.979 248.758C991.382 248.758 992.521 249.898 992.521 251.298C992.521 252.698 991.382 253.838 989.979 253.838C988.576 253.838 987.438 252.698 987.438 251.298C987.438 249.898 988.576 248.758 989.979 248.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1034.46 248.758C1035.87 248.758 1037.01 249.898 1037.01 251.298C1037.01 252.698 1035.87 253.838 1034.46 253.838C1033.06 253.838 1031.92 252.698 1031.92 251.298C1031.92 249.898 1033.06 248.758 1034.46 248.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M954.401 248.758C955.804 248.758 956.943 249.898 956.943 251.298C956.943 252.698 955.804 253.838 954.401 253.838C952.998 253.838 951.859 252.698 951.859 251.298C951.859 249.898 952.998 248.758 954.401 248.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M998.878 248.758C1000.28 248.758 1001.42 249.898 1001.42 251.298C1001.42 252.698 1000.28 253.838 998.878 253.838C997.474 253.838 996.336 252.698 996.336 251.298C996.336 249.898 997.474 248.758 998.878 248.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M963.292 248.758C964.695 248.758 965.833 249.898 965.833 251.298C965.833 252.698 964.695 253.838 963.292 253.838C961.888 253.838 960.75 252.698 960.75 251.298C960.75 249.898 961.888 248.758 963.292 248.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1007.78 248.758C1009.18 248.758 1010.32 249.898 1010.32 251.298C1010.32 252.698 1009.18 253.838 1007.78 253.838C1006.37 253.838 1005.23 252.698 1005.23 251.298C1005.23 249.898 1006.37 248.758 1007.78 248.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M972.19 248.758C973.593 248.758 974.732 249.898 974.732 251.298C974.732 252.698 973.593 253.838 972.19 253.838C970.787 253.838 969.648 252.698 969.648 251.298C969.648 249.898 970.787 248.758 972.19 248.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1016.67 248.758C1018.07 248.758 1019.21 249.898 1019.21 251.298C1019.21 252.698 1018.07 253.838 1016.67 253.838C1015.26 253.838 1014.12 252.698 1014.12 251.298C1014.12 249.898 1015.26 248.758 1016.67 248.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M936.604 248.758C938.007 248.758 939.146 249.898 939.146 251.298C939.146 252.698 938.007 253.838 936.604 253.838C935.201 253.838 934.062 252.698 934.062 251.298C934.062 249.898 935.201 248.758 936.604 248.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M981.089 248.758C982.492 248.758 983.63 249.898 983.63 251.298C983.63 252.698 982.492 253.838 981.089 253.838C979.685 253.838 978.547 252.698 978.547 251.298C978.547 249.898 979.685 248.758 981.089 248.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1025.57 248.758C1026.97 248.758 1028.11 249.898 1028.11 251.298C1028.11 252.698 1026.97 253.838 1025.57 253.838C1024.16 253.838 1023.02 252.698 1023.02 251.298C1023.02 249.898 1024.16 248.758 1025.57 248.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M945.503 257.672C946.906 257.672 948.044 258.812 948.044 260.212C948.044 261.612 946.906 262.752 945.503 262.752C944.099 262.752 942.961 261.612 942.961 260.212C942.961 258.812 944.099 257.672 945.503 257.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M989.979 257.672C991.382 257.672 992.521 258.812 992.521 260.212C992.521 261.612 991.382 262.752 989.979 262.752C988.576 262.752 987.438 261.612 987.438 260.212C987.438 258.812 988.576 257.672 989.979 257.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1034.46 257.672C1035.87 257.672 1037.01 258.812 1037.01 260.212C1037.01 261.612 1035.87 262.752 1034.46 262.752C1033.06 262.752 1031.92 261.612 1031.92 260.212C1031.92 258.812 1033.06 257.672 1034.46 257.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M954.401 257.672C955.804 257.672 956.943 258.812 956.943 260.212C956.943 261.612 955.804 262.752 954.401 262.752C952.998 262.752 951.859 261.612 951.859 260.212C951.859 258.812 952.998 257.672 954.401 257.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M998.878 257.672C1000.28 257.672 1001.42 258.812 1001.42 260.212C1001.42 261.612 1000.28 262.752 998.878 262.752C997.474 262.752 996.336 261.612 996.336 260.212C996.336 258.812 997.474 257.672 998.878 257.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M963.292 257.672C964.695 257.672 965.833 258.812 965.833 260.212C965.833 261.612 964.695 262.752 963.292 262.752C961.888 262.752 960.75 261.612 960.75 260.212C960.75 258.812 961.888 257.672 963.292 257.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1007.78 257.672C1009.18 257.672 1010.32 258.812 1010.32 260.212C1010.32 261.612 1009.18 262.752 1007.78 262.752C1006.37 262.752 1005.23 261.612 1005.23 260.212C1005.23 258.812 1006.37 257.672 1007.78 257.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M972.19 257.672C973.593 257.672 974.732 258.812 974.732 260.212C974.732 261.612 973.593 262.752 972.19 262.752C970.787 262.752 969.648 261.612 969.648 260.212C969.648 258.812 970.787 257.672 972.19 257.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1016.67 257.672C1018.07 257.672 1019.21 258.812 1019.21 260.212C1019.21 261.612 1018.07 262.752 1016.67 262.752C1015.26 262.752 1014.12 261.612 1014.12 260.212C1014.12 258.812 1015.26 257.672 1016.67 257.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M936.604 257.672C938.007 257.672 939.146 258.812 939.146 260.212C939.146 261.612 938.007 262.752 936.604 262.752C935.201 262.752 934.062 261.612 934.062 260.212C934.062 258.812 935.201 257.672 936.604 257.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M981.089 257.672C982.492 257.672 983.63 258.812 983.63 260.212C983.63 261.612 982.492 262.752 981.089 262.752C979.685 262.752 978.547 261.612 978.547 260.212C978.547 258.812 979.685 257.672 981.089 257.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1025.57 257.672C1026.97 257.672 1028.11 258.812 1028.11 260.212C1028.11 261.612 1026.97 262.752 1025.57 262.752C1024.16 262.752 1023.02 261.612 1023.02 260.212C1023.02 258.812 1024.16 257.672 1025.57 257.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M945.503 266.578C946.906 266.578 948.044 267.718 948.044 269.118C948.044 270.518 946.906 271.658 945.503 271.658C944.099 271.658 942.961 270.518 942.961 269.118C942.961 267.718 944.099 266.578 945.503 266.578Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M989.979 266.578C991.382 266.578 992.521 267.718 992.521 269.118C992.521 270.518 991.382 271.658 989.979 271.658C988.576 271.658 987.438 270.518 987.438 269.118C987.438 267.718 988.576 266.578 989.979 266.578Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1034.46 266.578C1035.87 266.578 1037.01 267.718 1037.01 269.118C1037.01 270.518 1035.87 271.658 1034.46 271.658C1033.06 271.658 1031.92 270.518 1031.92 269.118C1031.92 267.718 1033.06 266.578 1034.46 266.578Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M954.401 266.578C955.804 266.578 956.943 267.718 956.943 269.118C956.943 270.518 955.804 271.658 954.401 271.658C952.998 271.658 951.859 270.518 951.859 269.118C951.859 267.718 952.998 266.578 954.401 266.578Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M998.878 266.578C1000.28 266.578 1001.42 267.718 1001.42 269.118C1001.42 270.518 1000.28 271.658 998.878 271.658C997.474 271.658 996.336 270.518 996.336 269.118C996.336 267.718 997.474 266.578 998.878 266.578Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M963.292 266.578C964.695 266.578 965.833 267.718 965.833 269.118C965.833 270.518 964.695 271.658 963.292 271.658C961.888 271.658 960.75 270.518 960.75 269.118C960.75 267.718 961.888 266.578 963.292 266.578Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1007.78 266.578C1009.18 266.578 1010.32 267.718 1010.32 269.118C1010.32 270.518 1009.18 271.658 1007.78 271.658C1006.37 271.658 1005.23 270.518 1005.23 269.118C1005.23 267.718 1006.37 266.578 1007.78 266.578Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M972.19 266.578C973.593 266.578 974.732 267.718 974.732 269.118C974.732 270.518 973.593 271.658 972.19 271.658C970.787 271.658 969.648 270.518 969.648 269.118C969.648 267.718 970.787 266.578 972.19 266.578Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1016.67 266.578C1018.07 266.578 1019.21 267.718 1019.21 269.118C1019.21 270.518 1018.07 271.658 1016.67 271.658C1015.26 271.658 1014.12 270.518 1014.12 269.118C1014.12 267.718 1015.26 266.578 1016.67 266.578Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M936.542 265.586C937.945 265.586 939.083 266.726 939.083 268.126C939.083 269.526 937.945 270.666 936.542 270.666C935.138 270.666 934 269.526 934 268.126C934 266.726 935.138 265.586 936.542 265.586Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M981.089 266.578C982.492 266.578 983.63 267.718 983.63 269.118C983.63 270.518 982.492 271.658 981.089 271.658C979.685 271.658 978.547 270.518 978.547 269.118C978.547 267.718 979.685 266.578 981.089 266.578Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1025.57 266.578C1026.97 266.578 1028.11 267.718 1028.11 269.118C1028.11 270.518 1026.97 271.658 1025.57 271.658C1024.16 271.658 1023.02 270.518 1023.02 269.118C1023.02 267.718 1024.16 266.578 1025.57 266.578Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M989.979 275.484C991.382 275.484 992.521 276.625 992.521 278.025C992.521 279.425 991.382 280.565 989.979 280.565C988.576 280.565 987.438 279.425 987.438 278.025C987.438 276.625 988.576 275.484 989.979 275.484Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1034.46 275.484C1035.87 275.484 1037.01 276.625 1037.01 278.025C1037.01 279.425 1035.87 280.565 1034.46 280.565C1033.06 280.565 1031.92 279.425 1031.92 278.025C1031.92 276.625 1033.06 275.484 1034.46 275.484Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M998.878 275.484C1000.28 275.484 1001.42 276.625 1001.42 278.025C1001.42 279.425 1000.28 280.565 998.878 280.565C997.474 280.565 996.336 279.425 996.336 278.025C996.336 276.625 997.474 275.484 998.878 275.484Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M963.971 275.391C965.375 275.391 966.513 276.531 966.513 277.931C966.513 279.331 965.375 280.471 963.971 280.471C962.568 280.471 961.43 279.331 961.43 277.931C961.43 276.531 962.568 275.391 963.971 275.391Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1007.78 275.484C1009.18 275.484 1010.32 276.625 1010.32 278.025C1010.32 279.425 1009.18 280.565 1007.78 280.565C1006.37 280.565 1005.23 279.425 1005.23 278.025C1005.23 276.625 1006.37 275.484 1007.78 275.484Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M972.19 275.484C973.593 275.484 974.732 276.625 974.732 278.025C974.732 279.425 973.593 280.565 972.19 280.565C970.787 280.565 969.648 279.425 969.648 278.025C969.648 276.625 970.787 275.484 972.19 275.484Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1016.67 275.484C1018.07 275.484 1019.21 276.625 1019.21 278.025C1019.21 279.425 1018.07 280.565 1016.67 280.565C1015.26 280.565 1014.12 279.425 1014.12 278.025C1014.12 276.625 1015.26 275.484 1016.67 275.484Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M981.089 275.484C982.492 275.484 983.63 276.625 983.63 278.025C983.63 279.425 982.492 280.565 981.089 280.565C979.685 280.565 978.547 279.425 978.547 278.025C978.547 276.625 979.685 275.484 981.089 275.484Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1025.57 275.484C1026.97 275.484 1028.11 276.625 1028.11 278.025C1028.11 279.425 1026.97 280.565 1025.57 280.565C1024.16 280.565 1023.02 279.425 1023.02 278.025C1023.02 276.625 1024.16 275.484 1025.57 275.484Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M989.979 284.398C991.382 284.398 992.521 285.539 992.521 286.939C992.521 288.339 991.382 289.479 989.979 289.479C988.576 289.479 987.438 288.339 987.438 286.939C987.438 285.539 988.576 284.398 989.979 284.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1034.46 284.398C1035.87 284.398 1037.01 285.539 1037.01 286.939C1037.01 288.339 1035.87 289.479 1034.46 289.479C1033.06 289.479 1031.92 288.339 1031.92 286.939C1031.92 285.539 1033.06 284.398 1034.46 284.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M998.878 284.398C1000.28 284.398 1001.42 285.539 1001.42 286.939C1001.42 288.339 1000.28 289.479 998.878 289.479C997.474 289.479 996.336 288.339 996.336 286.939C996.336 285.539 997.474 284.398 998.878 284.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1007.78 284.398C1009.18 284.398 1010.32 285.539 1010.32 286.939C1010.32 288.339 1009.18 289.479 1007.78 289.479C1006.37 289.479 1005.23 288.339 1005.23 286.939C1005.23 285.539 1006.37 284.398 1007.78 284.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1016.67 284.398C1018.07 284.398 1019.21 285.539 1019.21 286.939C1019.21 288.339 1018.07 289.479 1016.67 289.479C1015.26 289.479 1014.12 288.339 1014.12 286.939C1014.12 285.539 1015.26 284.398 1016.67 284.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M981.448 284.266C982.851 284.266 983.99 285.406 983.99 286.806C983.99 288.206 982.851 289.346 981.448 289.346C980.045 289.346 978.906 288.206 978.906 286.806C978.906 285.406 980.045 284.266 981.448 284.266Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1025.57 284.398C1026.97 284.398 1028.11 285.539 1028.11 286.939C1028.11 288.339 1026.97 289.479 1025.57 289.479C1024.16 289.479 1023.02 288.339 1023.02 286.939C1023.02 285.539 1024.16 284.398 1025.57 284.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M991.307 293.227C992.711 293.227 993.849 294.367 993.849 295.767C993.849 297.167 992.711 298.307 991.307 298.307C989.904 298.307 988.766 297.167 988.766 295.767C988.766 294.367 989.904 293.227 991.307 293.227Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1034.46 293.305C1035.87 293.305 1037.01 294.445 1037.01 295.845C1037.01 297.245 1035.87 298.385 1034.46 298.385C1033.06 298.385 1031.92 297.245 1031.92 295.845C1031.92 294.445 1033.06 293.305 1034.46 293.305Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M998.878 293.305C1000.28 293.305 1001.42 294.445 1001.42 295.845C1001.42 297.245 1000.28 298.385 998.878 298.385C997.474 298.385 996.336 297.245 996.336 295.845C996.336 294.445 997.474 293.305 998.878 293.305Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1007.78 293.305C1009.18 293.305 1010.32 294.445 1010.32 295.845C1010.32 297.245 1009.18 298.385 1007.78 298.385C1006.37 298.385 1005.23 297.245 1005.23 295.845C1005.23 294.445 1006.37 293.305 1007.78 293.305Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1016.67 293.305C1018.07 293.305 1019.21 294.445 1019.21 295.845C1019.21 297.245 1018.07 298.385 1016.67 298.385C1015.26 298.385 1014.12 297.245 1014.12 295.845C1014.12 294.445 1015.26 293.305 1016.67 293.305Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1025.57 293.305C1026.97 293.305 1028.11 294.445 1028.11 295.845C1028.11 297.245 1026.97 298.385 1025.57 298.385C1024.16 298.385 1023.02 297.245 1023.02 295.845C1023.02 294.445 1024.16 293.305 1025.57 293.305Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1034.46 302.211C1035.87 302.211 1037.01 303.351 1037.01 304.751C1037.01 306.151 1035.87 307.291 1034.46 307.291C1033.06 307.291 1031.92 306.151 1031.92 304.751C1031.92 303.351 1033.06 302.211 1034.46 302.211Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M998.878 302.211C1000.28 302.211 1001.42 303.351 1001.42 304.751C1001.42 306.151 1000.28 307.291 998.878 307.291C997.474 307.291 996.336 306.151 996.336 304.751C996.336 303.351 997.474 302.211 998.878 302.211Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1007.78 302.211C1009.18 302.211 1010.32 303.351 1010.32 304.751C1010.32 306.151 1009.18 307.291 1007.78 307.291C1006.37 307.291 1005.23 306.151 1005.23 304.751C1005.23 303.351 1006.37 302.211 1007.78 302.211Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1016.67 302.211C1018.07 302.211 1019.21 303.351 1019.21 304.751C1019.21 306.151 1018.07 307.291 1016.67 307.291C1015.26 307.291 1014.12 306.151 1014.12 304.751C1014.12 303.351 1015.26 302.211 1016.67 302.211Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1025.57 302.211C1026.97 302.211 1028.11 303.351 1028.11 304.751C1028.11 306.151 1026.97 307.291 1025.57 307.291C1024.16 307.291 1023.02 306.151 1023.02 304.751C1023.02 303.351 1024.16 302.211 1025.57 302.211Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1034.46 311.125C1035.87 311.125 1037.01 312.265 1037.01 313.665C1037.01 315.065 1035.87 316.205 1034.46 316.205C1033.06 316.205 1031.92 315.065 1031.92 313.665C1031.92 312.265 1033.06 311.125 1034.46 311.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M998.878 311.125C1000.28 311.125 1001.42 312.265 1001.42 313.665C1001.42 315.065 1000.28 316.205 998.878 316.205C997.474 316.205 996.336 315.065 996.336 313.665C996.336 312.265 997.474 311.125 998.878 311.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1007.78 311.125C1009.18 311.125 1010.32 312.265 1010.32 313.665C1010.32 315.065 1009.18 316.205 1007.78 316.205C1006.37 316.205 1005.23 315.065 1005.23 313.665C1005.23 312.265 1006.37 311.125 1007.78 311.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1016.67 311.125C1018.07 311.125 1019.21 312.265 1019.21 313.665C1019.21 315.065 1018.07 316.205 1016.67 316.205C1015.26 316.205 1014.12 315.065 1014.12 313.665C1014.12 312.265 1015.26 311.125 1016.67 311.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1025.57 311.125C1026.97 311.125 1028.11 312.265 1028.11 313.665C1028.11 315.065 1026.97 316.205 1025.57 316.205C1024.16 316.205 1023.02 315.065 1023.02 313.665C1023.02 312.265 1024.16 311.125 1025.57 311.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1034.46 320.031C1035.87 320.031 1037.01 321.171 1037.01 322.571C1037.01 323.971 1035.87 325.112 1034.46 325.112C1033.06 325.112 1031.92 323.971 1031.92 322.571C1031.92 321.171 1033.06 320.031 1034.46 320.031Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1007.78 320.031C1009.18 320.031 1010.32 321.171 1010.32 322.571C1010.32 323.971 1009.18 325.112 1007.78 325.112C1006.37 325.112 1005.23 323.971 1005.23 322.571C1005.23 321.171 1006.37 320.031 1007.78 320.031Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1016.67 320.031C1018.07 320.031 1019.21 321.171 1019.21 322.571C1019.21 323.971 1018.07 325.112 1016.67 325.112C1015.26 325.112 1014.12 323.971 1014.12 322.571C1014.12 321.171 1015.26 320.031 1016.67 320.031Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1025.57 320.031C1026.97 320.031 1028.11 321.171 1028.11 322.571C1028.11 323.971 1026.97 325.112 1025.57 325.112C1024.16 325.112 1023.02 323.971 1023.02 322.571C1023.02 321.171 1024.16 320.031 1025.57 320.031Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1034.46 328.938C1035.87 328.938 1037.01 330.078 1037.01 331.478C1037.01 332.878 1035.87 334.018 1034.46 334.018C1033.06 334.018 1031.92 332.878 1031.92 331.478C1031.92 330.078 1033.06 328.938 1034.46 328.938Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1007.78 328.938C1009.18 328.938 1010.32 330.078 1010.32 331.478C1010.32 332.878 1009.18 334.018 1007.78 334.018C1006.37 334.018 1005.23 332.878 1005.23 331.478C1005.23 330.078 1006.37 328.938 1007.78 328.938Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1016.67 328.938C1018.07 328.938 1019.21 330.078 1019.21 331.478C1019.21 332.878 1018.07 334.018 1016.67 334.018C1015.26 334.018 1014.12 332.878 1014.12 331.478C1014.12 330.078 1015.26 328.938 1016.67 328.938Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1025.57 328.938C1026.97 328.938 1028.11 330.078 1028.11 331.478C1028.11 332.878 1026.97 334.018 1025.57 334.018C1024.16 334.018 1023.02 332.878 1023.02 331.478C1023.02 330.078 1024.16 328.938 1025.57 328.938Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1034.46 337.852C1035.87 337.852 1037.01 338.992 1037.01 340.392C1037.01 341.792 1035.87 342.932 1034.46 342.932C1033.06 342.932 1031.92 341.792 1031.92 340.392C1031.92 338.992 1033.06 337.852 1034.46 337.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1007.78 337.852C1009.18 337.852 1010.32 338.992 1010.32 340.392C1010.32 341.792 1009.18 342.932 1007.78 342.932C1006.37 342.932 1005.23 341.792 1005.23 340.392C1005.23 338.992 1006.37 337.852 1007.78 337.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1016.67 337.852C1018.07 337.852 1019.21 338.992 1019.21 340.392C1019.21 341.792 1018.07 342.932 1016.67 342.932C1015.26 342.932 1014.12 341.792 1014.12 340.392C1014.12 338.992 1015.26 337.852 1016.67 337.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1025.57 337.852C1026.97 337.852 1028.11 338.992 1028.11 340.392C1028.11 341.792 1026.97 342.932 1025.57 342.932C1024.16 342.932 1023.02 341.792 1023.02 340.392C1023.02 338.992 1024.16 337.852 1025.57 337.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M990.378 347.242C991.781 347.242 992.919 348.382 992.919 349.782C992.919 351.182 991.781 352.322 990.378 352.322C988.974 352.322 987.836 351.182 987.836 349.782C987.836 348.382 988.974 347.242 990.378 347.242Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1034.46 346.758C1035.87 346.758 1037.01 347.898 1037.01 349.298C1037.01 350.698 1035.87 351.838 1034.46 351.838C1033.06 351.838 1031.92 350.698 1031.92 349.298C1031.92 347.898 1033.06 346.758 1034.46 346.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M998.878 346.758C1000.28 346.758 1001.42 347.898 1001.42 349.298C1001.42 350.698 1000.28 351.838 998.878 351.838C997.474 351.838 996.336 350.698 996.336 349.298C996.336 347.898 997.474 346.758 998.878 346.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1007.78 346.758C1009.18 346.758 1010.32 347.898 1010.32 349.298C1010.32 350.698 1009.18 351.838 1007.78 351.838C1006.37 351.838 1005.23 350.698 1005.23 349.298C1005.23 347.898 1006.37 346.758 1007.78 346.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1016.67 346.758C1018.07 346.758 1019.21 347.898 1019.21 349.298C1019.21 350.698 1018.07 351.838 1016.67 351.838C1015.26 351.838 1014.12 350.698 1014.12 349.298C1014.12 347.898 1015.26 346.758 1016.67 346.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1025.57 346.758C1026.97 346.758 1028.11 347.898 1028.11 349.298C1028.11 350.698 1026.97 351.838 1025.57 351.838C1024.16 351.838 1023.02 350.698 1023.02 349.298C1023.02 347.898 1024.16 346.758 1025.57 346.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M989.979 355.664C991.382 355.664 992.521 356.804 992.521 358.204C992.521 359.604 991.382 360.744 989.979 360.744C988.576 360.744 987.438 359.604 987.438 358.204C987.438 356.804 988.576 355.664 989.979 355.664Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1034.46 355.664C1035.87 355.664 1037.01 356.804 1037.01 358.204C1037.01 359.604 1035.87 360.744 1034.46 360.744C1033.06 360.744 1031.92 359.604 1031.92 358.204C1031.92 356.804 1033.06 355.664 1034.46 355.664Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M998.878 355.664C1000.28 355.664 1001.42 356.804 1001.42 358.204C1001.42 359.604 1000.28 360.744 998.878 360.744C997.474 360.744 996.336 359.604 996.336 358.204C996.336 356.804 997.474 355.664 998.878 355.664Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1007.78 355.664C1009.18 355.664 1010.32 356.804 1010.32 358.204C1010.32 359.604 1009.18 360.744 1007.78 360.744C1006.37 360.744 1005.23 359.604 1005.23 358.204C1005.23 356.804 1006.37 355.664 1007.78 355.664Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1016.67 355.664C1018.07 355.664 1019.21 356.804 1019.21 358.204C1019.21 359.604 1018.07 360.744 1016.67 360.744C1015.26 360.744 1014.12 359.604 1014.12 358.204C1014.12 356.804 1015.26 355.664 1016.67 355.664Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1025.57 355.664C1026.97 355.664 1028.11 356.804 1028.11 358.204C1028.11 359.604 1026.97 360.744 1025.57 360.744C1024.16 360.744 1023.02 359.604 1023.02 358.204C1023.02 356.804 1024.16 355.664 1025.57 355.664Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M989.979 364.578C991.382 364.578 992.521 365.718 992.521 367.118C992.521 368.518 991.382 369.658 989.979 369.658C988.576 369.658 987.438 368.518 987.438 367.118C987.438 365.718 988.576 364.578 989.979 364.578Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M1034.46 364.578C1035.87 364.578 1037.01 365.718 1037.01 367.118C1037.01 368.518 1035.87 369.658 1034.46 369.658C1033.06 369.658 1031.92 368.518 1031.92 367.118C1031.92 365.718 1033.06 364.578 1034.46 364.578Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M998.878 364.578C1000.28 364.578 1001.42 365.718 1001.42 367.118C1001.42 368.518 1000.28 369.658 998.878 369.658C997.474 369.658 996.336 368.518 996.336 367.118C996.336 365.718 997.474 364.578 998.878 364.578Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M981.089 364.578C982.492 364.578 983.63 365.718 983.63 367.118C983.63 368.518 982.492 369.658 981.089 369.658C979.685 369.658 978.547 368.518 978.547 367.118C978.547 365.718 979.685 364.578 981.089 364.578Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
      </g>
      <path fill-rule="evenodd" clip-rule="evenodd"
        d="M837.737 337.93C839.14 337.93 840.279 339.07 840.279 340.47C840.279 341.87 839.14 343.01 837.737 343.01C836.334 343.01 835.195 341.87 835.195 340.47C835.195 339.07 836.334 337.93 837.737 337.93Z"
        class="fill-[#B8B7B7]" />
      <path fill-rule="evenodd" clip-rule="evenodd"
        d="M846.917 337.023C848.32 337.023 849.458 338.164 849.458 339.564C849.458 340.964 848.32 342.104 846.917 342.104C845.513 342.104 844.375 340.964 844.375 339.564C844.375 338.164 845.513 337.023 846.917 337.023Z"
        class="fill-[#B8B7B7]" />
      <path fill-rule="evenodd" clip-rule="evenodd"
        d="M718.073 348.617C719.476 348.617 720.615 349.757 720.615 351.157C720.615 352.557 719.476 353.697 718.073 353.697C716.67 353.697 715.531 352.557 715.531 351.157C715.531 349.757 716.67 348.617 718.073 348.617Z"
        class="fill-[#B8B7B7]" />
      <path fill-rule="evenodd" clip-rule="evenodd"
        d="M742.12 347.891C743.523 347.891 744.662 349.031 744.662 350.431C744.662 351.831 743.523 352.971 742.12 352.971C740.717 352.971 739.578 351.831 739.578 350.431C739.578 349.031 740.717 347.891 742.12 347.891Z"
        class="fill-[#B8B7B7]" />
      <path fill-rule="evenodd" clip-rule="evenodd"
        d="M832.073 347.023C833.476 347.023 834.615 348.164 834.615 349.564C834.615 350.964 833.476 352.104 832.073 352.104C830.67 352.104 829.531 350.964 829.531 349.564C829.531 348.164 830.67 347.023 832.073 347.023Z"
        class="fill-[#B8B7B7]" />
      <path fill-rule="evenodd" clip-rule="evenodd"
        d="M838.745 346.758C840.148 346.758 841.286 347.898 841.286 349.298C841.286 350.698 840.148 351.838 838.745 351.838C837.342 351.838 836.203 350.698 836.203 349.298C836.203 347.898 837.342 346.758 838.745 346.758Z"
        class="fill-[#B8B7B7]" />
      <path fill-rule="evenodd" clip-rule="evenodd"
        d="M722.393 354.312C723.797 354.312 724.935 355.453 724.935 356.853C724.935 358.253 723.797 359.393 722.393 359.393C720.99 359.393 719.852 358.253 719.852 356.853C719.852 355.453 720.99 354.312 722.393 354.312Z"
        class="fill-[#B8B7B7]" />
      <path fill-rule="evenodd" clip-rule="evenodd"
        d="M829.854 355.664C831.257 355.664 832.396 356.804 832.396 358.204C832.396 359.604 831.257 360.744 829.854 360.744C828.451 360.744 827.312 359.604 827.312 358.204C827.312 356.804 828.451 355.664 829.854 355.664Z"
        class="fill-[#B8B7B7]" />
      <path fill-rule="evenodd" clip-rule="evenodd"
        d="M705.573 355.734C706.976 355.734 708.115 356.875 708.115 358.274C708.115 359.674 706.976 360.815 705.573 360.815C704.17 360.815 703.031 359.674 703.031 358.274C703.031 356.875 704.17 355.734 705.573 355.734Z"
        class="fill-[#B8B7B7]" />
      <path fill-rule="evenodd" clip-rule="evenodd"
        d="M794.268 355.664C795.671 355.664 796.81 356.804 796.81 358.204C796.81 359.604 795.671 360.744 794.268 360.744C792.865 360.744 791.727 359.604 791.727 358.204C791.727 356.804 792.865 355.664 794.268 355.664Z"
        class="fill-[#B8B7B7]" />
      <path fill-rule="evenodd" clip-rule="evenodd"
        d="M714.174 355.266C715.578 355.266 716.716 356.406 716.716 357.806C716.716 359.206 715.578 360.346 714.174 360.346C712.771 360.346 711.633 359.206 711.633 357.806C711.633 356.406 712.771 355.266 714.174 355.266Z"
        class="fill-[#B8B7B7]" />
      <path fill-rule="evenodd" clip-rule="evenodd"
        d="M635.167 364.578C636.57 364.578 637.708 365.718 637.708 367.118C637.708 368.518 636.57 369.658 635.167 369.658C633.763 369.658 632.625 368.518 632.625 367.118C632.625 365.718 633.763 364.578 635.167 364.578Z"
        class="fill-[#B8B7B7]" />
      <path fill-rule="evenodd" clip-rule="evenodd"
        d="M676.979 364.578C678.382 364.578 679.521 365.718 679.521 367.118C679.521 368.518 678.382 369.658 676.979 369.658C675.576 369.658 674.438 368.518 674.438 367.118C674.438 365.718 675.576 364.578 676.979 364.578Z"
        class="fill-[#B8B7B7]" />
      <path fill-rule="evenodd" clip-rule="evenodd"
        d="M643.237 367.094C644.64 367.094 645.779 368.234 645.779 369.634C645.779 371.034 644.64 372.174 643.237 372.174C641.834 372.174 640.695 371.034 640.695 369.634C640.695 368.234 641.834 367.094 643.237 367.094Z"
        class="fill-[#B8B7B7]" />
      <path fill-rule="evenodd" clip-rule="evenodd"
        d="M685.878 364.578C687.281 364.578 688.419 365.718 688.419 367.118C688.419 368.518 687.281 369.658 685.878 369.658C684.474 369.658 683.336 368.518 683.336 367.118C683.336 365.718 684.474 364.578 685.878 364.578Z"
        class="fill-[#B8B7B7]" />
      <path fill-rule="evenodd" clip-rule="evenodd"
        d="M776.479 364.578C777.882 364.578 779.021 365.718 779.021 367.118C779.021 368.518 777.882 369.658 776.479 369.658C775.076 369.658 773.938 368.518 773.938 367.118C773.938 365.718 775.076 364.578 776.479 364.578Z"
        class="fill-[#B8B7B7]" />
      <path fill-rule="evenodd" clip-rule="evenodd"
        d="M820.096 366.766C821.5 366.766 822.638 367.906 822.638 369.306C822.638 370.706 821.5 371.846 820.096 371.846C818.693 371.846 817.555 370.706 817.555 369.306C817.555 367.906 818.693 366.766 820.096 366.766Z"
        class="fill-[#B8B7B7]" />
      <path fill-rule="evenodd" clip-rule="evenodd"
        d="M651.94 367.43C653.343 367.43 654.482 368.57 654.482 369.97C654.482 371.37 653.343 372.51 651.94 372.51C650.537 372.51 649.398 371.37 649.398 369.97C649.398 368.57 650.537 367.43 651.94 367.43Z"
        class="fill-[#B8B7B7]" />
      <path fill-rule="evenodd" clip-rule="evenodd"
        d="M748.241 364C749.523 364 750.56 365.039 750.56 366.317C750.56 367.595 749.523 368.635 748.241 368.635C746.96 368.635 745.922 367.595 745.922 366.317C745.922 365.039 746.96 364 748.241 364Z"
        class="fill-[#B8B7B7]" />
      <path fill-rule="evenodd" clip-rule="evenodd"
        d="M755.253 362.375C756.656 362.375 757.794 363.515 757.794 364.915C757.794 366.315 756.656 367.455 755.253 367.455C753.849 367.455 752.711 366.315 752.711 364.915C752.711 363.515 753.849 362.375 755.253 362.375Z"
        class="fill-[#B8B7B7]" />
      <g id="NTB" :class="[
        'group cursor-pointer transition-colors hover:fill-secondary',
        activeRegion === 'NTB' ? 'fill-secondary' : 'fill-[#B8B7B7]'
      ]" @mouseenter="handleClick($event, 'NTB')" @click="handleClick($event, 'NTB')">
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M589.667 369.438C591.07 369.438 592.208 370.578 592.208 371.978C592.208 373.378 591.07 374.518 589.667 374.518C588.263 374.518 587.125 373.378 587.125 371.978C587.125 370.578 588.263 369.438 589.667 369.438Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M598.565 373.484C599.968 373.484 601.107 374.625 601.107 376.025C601.107 377.425 599.968 378.565 598.565 378.565C597.162 378.565 596.023 377.425 596.023 376.025C596.023 374.625 597.162 373.484 598.565 373.484Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M647.69 372.586C649.093 372.586 650.232 373.726 650.232 375.126C650.232 376.526 649.093 377.666 647.69 377.666C646.287 377.666 645.148 376.526 645.148 375.126C645.148 373.726 646.287 372.586 647.69 372.586Z"
          class="fill-[#B8B7B7]" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M607.456 373.484C608.859 373.484 609.997 374.625 609.997 376.025C609.997 377.425 608.859 378.565 607.456 378.565C606.052 378.565 604.914 377.425 604.914 376.025C604.914 374.625 606.052 373.484 607.456 373.484Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M571.878 369.438C573.281 369.438 574.419 370.578 574.419 371.978C574.419 373.378 573.281 374.518 571.878 374.518C570.474 374.518 569.336 373.378 569.336 371.978C569.336 370.578 570.474 369.438 571.878 369.438Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M616.354 373.484C617.757 373.484 618.896 374.625 618.896 376.025C618.896 377.425 617.757 378.565 616.354 378.565C614.951 378.565 613.812 377.425 613.812 376.025C613.812 374.625 614.951 373.484 616.354 373.484Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M663.479 371.164C664.882 371.164 666.021 372.304 666.021 373.704C666.021 375.104 664.882 376.244 663.479 376.244C662.076 376.244 660.938 375.104 660.938 373.704C660.938 372.304 662.076 371.164 663.479 371.164Z"
          class="fill-[#B8B7B7]" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M580.768 369.438C582.172 369.438 583.31 370.578 583.31 371.978C583.31 373.378 582.172 374.518 580.768 374.518C579.365 374.518 578.227 373.378 578.227 371.978C578.227 370.578 579.365 369.438 580.768 369.438Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M625.253 374.578C626.656 374.578 627.794 375.718 627.794 377.118C627.794 378.518 626.656 379.658 625.253 379.658C623.849 379.658 622.711 378.518 622.711 377.118C622.711 375.718 623.849 374.578 625.253 374.578Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M589.667 378.75C591.07 378.75 592.208 379.89 592.208 381.29C592.208 382.69 591.07 383.83 589.667 383.83C588.263 383.83 587.125 382.69 587.125 381.29C587.125 379.89 588.263 378.75 589.667 378.75Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M598.815 381.156C600.218 381.156 601.357 382.296 601.357 383.696C601.357 385.096 600.218 386.237 598.815 386.237C597.412 386.237 596.273 385.096 596.273 383.696C596.273 382.296 597.412 381.156 598.815 381.156Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M571.878 378.75C573.281 378.75 574.419 379.89 574.419 381.29C574.419 382.69 573.281 383.83 571.878 383.83C570.474 383.83 569.336 382.69 569.336 381.29C569.336 379.89 570.474 378.75 571.878 378.75Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M560.346 376.203C561.75 376.203 562.888 377.343 562.888 378.743C562.888 380.143 561.75 381.283 560.346 381.283C558.943 381.283 557.805 380.143 557.805 378.743C557.805 377.343 558.943 376.203 560.346 376.203Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M580.768 378.75C582.172 378.75 583.31 379.89 583.31 381.29C583.31 382.69 582.172 383.83 580.768 383.83C579.365 383.83 578.227 382.69 578.227 381.29C578.227 379.89 579.365 378.75 580.768 378.75Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M678.628 391.305C680.031 391.305 681.169 392.445 681.169 393.845C681.169 395.245 680.031 396.385 678.628 396.385C677.224 396.385 676.086 395.245 676.086 393.845C676.086 392.445 677.224 391.305 678.628 391.305Z"
          class="fill-[#B8B7B7]" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M665.292 393.023C666.695 393.023 667.833 394.164 667.833 395.564C667.833 396.964 666.695 398.104 665.292 398.104C663.888 398.104 662.75 396.964 662.75 395.564C662.75 394.164 663.888 393.023 665.292 393.023Z"
          class="fill-[#B8B7B7]" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M545.19 400.211C546.593 400.211 547.732 401.351 547.732 402.751C547.732 404.151 546.593 405.291 545.19 405.291C543.787 405.291 542.648 404.151 542.648 402.751C542.648 401.351 543.787 400.211 545.19 400.211Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M678.628 400.211C680.031 400.211 681.169 401.351 681.169 402.751C681.169 404.151 680.031 405.291 678.628 405.291C677.224 405.291 676.086 404.151 676.086 402.751C676.086 401.351 677.224 400.211 678.628 400.211Z"
          class="fill-[#B8B7B7]" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M554.081 400.211C555.484 400.211 556.622 401.351 556.622 402.751C556.622 404.151 555.484 405.291 554.081 405.291C552.678 405.291 551.539 404.151 551.539 402.751C551.539 401.351 552.678 400.211 554.081 400.211Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M562.979 400.211C564.382 400.211 565.521 401.351 565.521 402.751C565.521 404.151 564.382 405.291 562.979 405.291C561.576 405.291 560.438 404.151 560.438 402.751C560.438 401.351 561.576 400.211 562.979 400.211Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M570.714 400.211C572.117 400.211 573.255 401.351 573.255 402.751C573.255 404.151 572.117 405.291 570.714 405.291C569.31 405.291 568.172 404.151 568.172 402.751C568.172 401.351 569.31 400.211 570.714 400.211Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M660.839 400.211C662.242 400.211 663.38 401.351 663.38 402.751C663.38 404.151 662.242 405.291 660.839 405.291C659.435 405.291 658.297 404.151 658.297 402.751C658.297 401.351 659.435 400.211 660.839 400.211Z"
          class="fill-[#B8B7B7]" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M669.729 400.211C671.132 400.211 672.271 401.351 672.271 402.751C672.271 404.151 671.132 405.291 669.729 405.291C668.326 405.291 667.188 404.151 667.188 402.751C667.188 401.351 668.326 400.211 669.729 400.211Z"
          class="fill-[#B8B7B7]" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M564.135 409.117C565.539 409.117 566.677 410.257 566.677 411.657C566.677 413.057 565.539 414.197 564.135 414.197C562.732 414.197 561.594 413.057 561.594 411.657C561.594 410.257 562.732 409.117 564.135 409.117Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M651.94 409.117C653.343 409.117 654.482 410.257 654.482 411.657C654.482 413.057 653.343 414.197 651.94 414.197C650.537 414.197 649.398 413.057 649.398 411.657C649.398 410.257 650.537 409.117 651.94 409.117Z"
          class="fill-[#B8B7B7]" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M571.878 409.117C573.281 409.117 574.419 410.257 574.419 411.657C574.419 413.057 573.281 414.197 571.878 414.197C570.474 414.197 569.336 413.057 569.336 411.657C569.336 410.257 570.474 409.117 571.878 409.117Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M660.839 409.117C662.242 409.117 663.38 410.257 663.38 411.657C663.38 413.057 662.242 414.197 660.839 414.197C659.435 414.197 658.297 413.057 658.297 411.657C658.297 410.257 659.435 409.117 660.839 409.117Z"
          class="fill-[#B8B7B7]" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M580.245 407.695C581.648 407.695 582.786 408.835 582.786 410.235C582.786 411.635 581.648 412.776 580.245 412.776C578.842 412.776 577.703 411.635 577.703 410.235C577.703 408.835 578.842 407.695 580.245 407.695Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M669.729 409.117C671.132 409.117 672.271 410.257 672.271 411.657C672.271 413.057 671.132 414.197 669.729 414.197C668.326 414.197 667.188 413.057 667.188 411.657C667.188 410.257 668.326 409.117 669.729 409.117Z"
          class="fill-[#B8B7B7]" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M651.94 418.031C653.343 418.031 654.482 419.171 654.482 420.571C654.482 421.971 653.343 423.112 651.94 423.112C650.537 423.112 649.398 421.971 649.398 420.571C649.398 419.171 650.537 418.031 651.94 418.031Z"
          class="fill-[#B8B7B7]" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M572.37 417.289C573.773 417.289 574.911 418.429 574.911 419.829C574.911 421.229 573.773 422.369 572.37 422.369C570.967 422.369 569.828 421.229 569.828 419.829C569.828 418.429 570.967 417.289 572.37 417.289Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M580.245 416.602C581.648 416.602 582.786 417.742 582.786 419.142C582.786 420.542 581.648 421.682 580.245 421.682C578.842 421.682 577.703 420.542 577.703 419.142C577.703 417.742 578.842 416.602 580.245 416.602Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M631.104 434.922C632.507 434.922 633.646 436.062 633.646 437.462C633.646 438.862 632.507 440.002 631.104 440.002C629.701 440.002 628.562 438.862 628.562 437.462C628.562 436.062 629.701 434.922 631.104 434.922Z"
          class="fill-[#B8B7B7]" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M634.229 428.617C635.632 428.617 636.771 429.757 636.771 431.157C636.771 432.557 635.632 433.697 634.229 433.697C632.826 433.697 631.688 432.557 631.688 431.157C631.688 429.757 632.826 428.617 634.229 428.617Z"
          class="fill-[#B8B7B7]" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M607.198 424.688C608.601 424.688 609.74 425.828 609.74 427.228C609.74 428.628 608.601 429.768 607.198 429.768C605.795 429.768 604.656 428.628 604.656 427.228C604.656 425.828 605.795 424.688 607.198 424.688Z"
          class="fill-[#B8B7B7]" />
      </g>
      <g id="bali" :class="[
        'group cursor-pointer transition-colors hover:fill-secondary',
        activeRegion === 'bali' ? 'fill-secondary' : 'fill-[#B8B7B7]'
      ]" @mouseenter="handleClick($event, 'bali')" @click="handleClick($event, 'bali')">
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M548.643 363.773C550.047 363.773 551.185 364.914 551.185 366.314C551.185 367.714 550.047 368.854 548.643 368.854C547.24 368.854 546.102 367.714 546.102 366.314C546.102 364.914 547.24 363.773 548.643 363.773Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M492.542 365C493.945 365 495.083 366.14 495.083 367.54C495.083 368.94 493.945 370.08 492.542 370.08C491.138 370.08 490 368.94 490 367.54C490 366.14 491.138 365 492.542 365Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M501.542 365C502.945 365 504.083 366.14 504.083 367.54C504.083 368.94 502.945 370.08 501.542 370.08C500.138 370.08 499 368.94 499 367.54C499 366.14 500.138 365 501.542 365Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M510.542 365C511.945 365 513.083 366.14 513.083 367.54C513.083 368.94 511.945 370.08 510.542 370.08C509.138 370.08 508 368.94 508 367.54C508 366.14 509.138 365 510.542 365Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M500.542 373C501.945 373 503.083 374.14 503.083 375.54C503.083 376.94 501.945 378.08 500.542 378.08C499.138 378.08 498 376.94 498 375.54C498 374.14 499.138 373 500.542 373Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M545.542 373C546.945 373 548.083 374.14 548.083 375.54C548.083 376.94 546.945 378.08 545.542 378.08C544.138 378.08 543 376.94 543 375.54C543 374.14 544.138 373 545.542 373Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M509.542 373C510.945 373 512.083 374.14 512.083 375.54C512.083 376.94 510.945 378.08 509.542 378.08C508.138 378.08 507 376.94 507 375.54C507 374.14 508.138 373 509.542 373Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M518.542 373C519.945 373 521.083 374.14 521.083 375.54C521.083 376.94 519.945 378.08 518.542 378.08C517.138 378.08 516 376.94 516 375.54C516 374.14 517.138 373 518.542 373Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M482.917 373C484.32 373 485.458 374.14 485.458 375.54C485.458 376.94 484.32 378.08 482.917 378.08C481.513 378.08 480.375 376.94 480.375 375.54C480.375 374.14 481.513 373 482.917 373Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M483.542 365C484.945 365 486.083 366.14 486.083 367.54C486.083 368.94 484.945 370.08 483.542 370.08C482.138 370.08 481 368.94 481 367.54C481 366.14 482.138 365 483.542 365Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M527.542 373C528.945 373 530.083 374.14 530.083 375.54C530.083 376.94 528.945 378.08 527.542 378.08C526.138 378.08 525 376.94 525 375.54C525 374.14 526.138 373 527.542 373Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M491.542 373C492.945 373 494.083 374.14 494.083 375.54C494.083 376.94 492.945 378.08 491.542 378.08C490.138 378.08 489 376.94 489 375.54C489 374.14 490.138 373 491.542 373Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M536.542 373C537.945 373 539.083 374.14 539.083 375.54C539.083 376.94 537.945 378.08 536.542 378.08C535.138 378.08 534 376.94 534 375.54C534 374.14 535.138 373 536.542 373Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M491.542 381C492.945 381 494.083 382.14 494.083 383.54C494.083 384.94 492.945 386.08 491.542 386.08C490.138 386.08 489 384.94 489 383.54C489 382.14 490.138 381 491.542 381Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M500.542 381C501.945 381 503.083 382.14 503.083 383.54C503.083 384.94 501.945 386.08 500.542 386.08C499.138 386.08 498 384.94 498 383.54C498 382.14 499.138 381 500.542 381Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M509.542 381C510.945 381 512.083 382.14 512.083 383.54C512.083 384.94 510.945 386.08 509.542 386.08C508.138 386.08 507 384.94 507 383.54C507 382.14 508.138 381 509.542 381Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M482.917 381C484.32 381 485.458 382.14 485.458 383.54C485.458 384.94 484.32 386.08 482.917 386.08C481.513 386.08 480.375 384.94 480.375 383.54C480.375 382.14 481.513 381 482.917 381Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M518.542 381C519.945 381 521.083 382.14 521.083 383.54C521.083 384.94 519.945 386.08 518.542 386.08C517.138 386.08 516 384.94 516 383.54C516 382.14 517.138 381 518.542 381Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M542.628 380.961C544.031 380.961 545.169 382.101 545.169 383.501C545.169 384.901 544.031 386.041 542.628 386.041C541.224 386.041 540.086 384.901 540.086 383.501C540.086 382.101 541.224 380.961 542.628 380.961Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M519.542 365C520.945 365 522.083 366.14 522.083 367.54C522.083 368.94 520.945 370.08 519.542 370.08C518.138 370.08 517 368.94 517 367.54C517 366.14 518.138 365 519.542 365Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
      </g>
      <g id="jawa" :class="[
        'group cursor-pointer transition-colors hover:fill-secondary',
        activeRegion === 'jawa' ? 'fill-secondary' : 'fill-[#B8B7B7]'
      ]" @mouseenter="handleClick($event, 'jawa')" @click="handleClick($event, 'jawa')">
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M278.315 311.125C279.718 311.125 280.857 312.265 280.857 313.665C280.857 315.065 279.718 316.205 278.315 316.205C276.912 316.205 275.773 315.065 275.773 313.665C275.773 312.265 276.912 311.125 278.315 311.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M251.628 311.125C253.031 311.125 254.169 312.265 254.169 313.665C254.169 315.065 253.031 316.205 251.628 316.205C250.224 316.205 249.086 315.065 249.086 313.665C249.086 312.265 250.224 311.125 251.628 311.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M260.518 311.125C261.921 311.125 263.06 312.265 263.06 313.665C263.06 315.065 261.921 316.205 260.518 316.205C259.115 316.205 257.977 315.065 257.977 313.665C257.977 312.265 259.115 311.125 260.518 311.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M269.417 311.125C270.82 311.125 271.958 312.265 271.958 313.665C271.958 315.065 270.82 316.205 269.417 316.205C268.013 316.205 266.875 315.065 266.875 313.665C266.875 312.265 268.013 311.125 269.417 311.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M278.315 320.031C279.718 320.031 280.857 321.171 280.857 322.571C280.857 323.971 279.718 325.112 278.315 325.112C276.912 325.112 275.773 323.971 275.773 322.571C275.773 321.171 276.912 320.031 278.315 320.031Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M243.956 320.031C245.359 320.031 246.497 321.171 246.497 322.571C246.497 323.971 245.359 325.112 243.956 325.112C242.553 325.112 241.414 323.971 241.414 322.571C241.414 321.171 242.553 320.031 243.956 320.031Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M232.401 326.039C233.804 326.039 234.943 327.179 234.943 328.579C234.943 329.979 233.804 331.119 232.401 331.119C230.998 331.119 229.859 329.979 229.859 328.579C229.859 327.179 230.998 326.039 232.401 326.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M287.206 320.031C288.609 320.031 289.747 321.171 289.747 322.571C289.747 323.971 288.609 325.112 287.206 325.112C285.803 325.112 284.664 323.971 284.664 322.571C284.664 321.171 285.803 320.031 287.206 320.031Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M251.628 320.031C253.031 320.031 254.169 321.171 254.169 322.571C254.169 323.971 253.031 325.112 251.628 325.112C250.224 325.112 249.086 323.971 249.086 322.571C249.086 321.171 250.224 320.031 251.628 320.031Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M296.104 320.031C297.507 320.031 298.646 321.171 298.646 322.571C298.646 323.971 297.507 325.112 296.104 325.112C294.701 325.112 293.562 323.971 293.562 322.571C293.562 321.171 294.701 320.031 296.104 320.031Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M260.518 320.031C261.921 320.031 263.06 321.171 263.06 322.571C263.06 323.971 261.921 325.112 260.518 325.112C259.115 325.112 257.977 323.971 257.977 322.571C257.977 321.171 259.115 320.031 260.518 320.031Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M305.003 320.031C306.406 320.031 307.544 321.171 307.544 322.571C307.544 323.971 306.406 325.112 305.003 325.112C303.599 325.112 302.461 323.971 302.461 322.571C302.461 321.171 303.599 320.031 305.003 320.031Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M269.417 320.031C270.82 320.031 271.958 321.171 271.958 322.571C271.958 323.971 270.82 325.112 269.417 325.112C268.013 325.112 266.875 323.971 266.875 322.571C266.875 321.171 268.013 320.031 269.417 320.031Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M359.596 320.031C361 320.031 362.138 321.171 362.138 322.571C362.138 323.971 361 325.112 359.596 325.112C358.193 325.112 357.055 323.971 357.055 322.571C357.055 321.171 358.193 320.031 359.596 320.031Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M278.315 328.945C279.718 328.945 280.857 330.085 280.857 331.485C280.857 332.885 279.718 334.026 278.315 334.026C276.912 334.026 275.773 332.885 275.773 331.485C275.773 330.085 276.912 328.945 278.315 328.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M322.792 329.508C324.195 329.508 325.333 330.648 325.333 332.048C325.333 333.448 324.195 334.588 322.792 334.588C321.388 334.588 320.25 333.448 320.25 332.048C320.25 330.648 321.388 329.508 322.792 329.508Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M367.268 328.945C368.672 328.945 369.81 330.085 369.81 331.485C369.81 332.885 368.672 334.026 367.268 334.026C365.865 334.026 364.727 332.885 364.727 331.485C364.727 330.085 365.865 328.945 367.268 328.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M287.206 328.945C288.609 328.945 289.747 330.085 289.747 331.485C289.747 332.885 288.609 334.026 287.206 334.026C285.803 334.026 284.664 332.885 284.664 331.485C284.664 330.085 285.803 328.945 287.206 328.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M376.167 328.945C377.57 328.945 378.708 330.085 378.708 331.485C378.708 332.885 377.57 334.026 376.167 334.026C374.763 334.026 373.625 332.885 373.625 331.485C373.625 330.085 374.763 328.945 376.167 328.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M462.776 329.836C464.179 329.836 465.318 330.976 465.318 332.376C465.318 333.776 464.179 334.916 462.776 334.916C461.373 334.916 460.234 333.776 460.234 332.376C460.234 330.976 461.373 329.836 462.776 329.836Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M252.456 328.945C253.859 328.945 254.997 330.085 254.997 331.485C254.997 332.885 253.859 334.026 252.456 334.026C251.053 334.026 249.914 332.885 249.914 331.485C249.914 330.085 251.053 328.945 252.456 328.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M241.237 327.203C242.64 327.203 243.779 328.343 243.779 329.743C243.779 331.143 242.64 332.283 241.237 332.283C239.834 332.283 238.695 331.143 238.695 329.743C238.695 328.343 239.834 327.203 241.237 327.203Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M296.104 328.945C297.507 328.945 298.646 330.085 298.646 331.485C298.646 332.885 297.507 334.026 296.104 334.026C294.701 334.026 293.562 332.885 293.562 331.485C293.562 330.085 294.701 328.945 296.104 328.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M385.065 328.945C386.468 328.945 387.607 330.085 387.607 331.485C387.607 332.885 386.468 334.026 385.065 334.026C383.662 334.026 382.523 332.885 382.523 331.485C382.523 330.085 383.662 328.945 385.065 328.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M260.518 328.945C261.921 328.945 263.06 330.085 263.06 331.485C263.06 332.885 261.921 334.026 260.518 334.026C259.115 334.026 257.977 332.885 257.977 331.485C257.977 330.085 259.115 328.945 260.518 328.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M305.003 328.945C306.406 328.945 307.544 330.085 307.544 331.485C307.544 332.885 306.406 334.026 305.003 334.026C303.599 334.026 302.461 332.885 302.461 331.485C302.461 330.085 303.599 328.945 305.003 328.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M393.956 330.867C395.359 330.867 396.497 332.007 396.497 333.407C396.497 334.807 395.359 335.947 393.956 335.947C392.553 335.947 391.414 334.807 391.414 333.407C391.414 332.007 392.553 330.867 393.956 330.867Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M269.417 328.945C270.82 328.945 271.958 330.085 271.958 331.485C271.958 332.885 270.82 334.026 269.417 334.026C268.013 334.026 266.875 332.885 266.875 331.485C266.875 330.085 268.013 328.945 269.417 328.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M313.893 328.945C315.296 328.945 316.435 330.085 316.435 331.485C316.435 332.885 315.296 334.026 313.893 334.026C312.49 334.026 311.352 332.885 311.352 331.485C311.352 330.085 312.49 328.945 313.893 328.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M358.378 328.945C359.781 328.945 360.919 330.085 360.919 331.485C360.919 332.885 359.781 334.026 358.378 334.026C356.974 334.026 355.836 332.885 355.836 331.485C355.836 330.085 356.974 328.945 358.378 328.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M278.315 337.852C279.718 337.852 280.857 338.992 280.857 340.392C280.857 341.792 279.718 342.932 278.315 342.932C276.912 342.932 275.773 341.792 275.773 340.392C275.773 338.992 276.912 337.852 278.315 337.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M322.792 337.852C324.195 337.852 325.333 338.992 325.333 340.392C325.333 341.792 324.195 342.932 322.792 342.932C321.388 342.932 320.25 341.792 320.25 340.392C320.25 338.992 321.388 337.852 322.792 337.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M367.268 337.852C368.672 337.852 369.81 338.992 369.81 340.392C369.81 341.792 368.672 342.932 367.268 342.932C365.865 342.932 364.727 341.792 364.727 340.392C364.727 338.992 365.865 337.852 367.268 337.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M411.753 337.555C413.156 337.555 414.294 338.695 414.294 340.095C414.294 341.495 413.156 342.635 411.753 342.635C410.349 342.635 409.211 341.495 409.211 340.095C409.211 338.695 410.349 337.555 411.753 337.555Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M287.206 337.852C288.609 337.852 289.747 338.992 289.747 340.392C289.747 341.792 288.609 342.932 287.206 342.932C285.803 342.932 284.664 341.792 284.664 340.392C284.664 338.992 285.803 337.852 287.206 337.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M331.69 337.852C333.093 337.852 334.232 338.992 334.232 340.392C334.232 341.792 333.093 342.932 331.69 342.932C330.287 342.932 329.148 341.792 329.148 340.392C329.148 338.992 330.287 337.852 331.69 337.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M376.167 337.852C377.57 337.852 378.708 338.992 378.708 340.392C378.708 341.792 377.57 342.932 376.167 342.932C374.763 342.932 373.625 341.792 373.625 340.392C373.625 338.992 374.763 337.852 376.167 337.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M420.643 337.055C422.046 337.055 423.185 338.195 423.185 339.595C423.185 340.995 422.046 342.135 420.643 342.135C419.24 342.135 418.102 340.995 418.102 339.595C418.102 338.195 419.24 337.055 420.643 337.055Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M296.104 337.852C297.507 337.852 298.646 338.992 298.646 340.392C298.646 341.792 297.507 342.932 296.104 342.932C294.701 342.932 293.562 341.792 293.562 340.392C293.562 338.992 294.701 337.852 296.104 337.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M340.581 337.852C341.984 337.852 343.122 338.992 343.122 340.392C343.122 341.792 341.984 342.932 340.581 342.932C339.178 342.932 338.039 341.792 338.039 340.392C338.039 338.992 339.178 337.852 340.581 337.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M341.01 331.133C342.414 331.133 343.552 332.273 343.552 333.673C343.552 335.073 342.414 336.213 341.01 336.213C339.607 336.213 338.469 335.073 338.469 333.673C338.469 332.273 339.607 331.133 341.01 331.133Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M385.065 337.852C386.468 337.852 387.607 338.992 387.607 340.392C387.607 341.792 386.468 342.932 385.065 342.932C383.662 342.932 382.523 341.792 382.523 340.392C382.523 338.992 383.662 337.852 385.065 337.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M260.518 337.852C261.921 337.852 263.06 338.992 263.06 340.392C263.06 341.792 261.921 342.932 260.518 342.932C259.115 342.932 257.977 341.792 257.977 340.392C257.977 338.992 259.115 337.852 260.518 337.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M305.003 337.852C306.406 337.852 307.544 338.992 307.544 340.392C307.544 341.792 306.406 342.932 305.003 342.932C303.599 342.932 302.461 341.792 302.461 340.392C302.461 338.992 303.599 337.852 305.003 337.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M349.479 337.852C350.882 337.852 352.021 338.992 352.021 340.392C352.021 341.792 350.882 342.932 349.479 342.932C348.076 342.932 346.938 341.792 346.938 340.392C346.938 338.992 348.076 337.852 349.479 337.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M393.956 337.852C395.359 337.852 396.497 338.992 396.497 340.392C396.497 341.792 395.359 342.932 393.956 342.932C392.553 342.932 391.414 341.792 391.414 340.392C391.414 338.992 392.553 337.852 393.956 337.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M269.417 337.852C270.82 337.852 271.958 338.992 271.958 340.392C271.958 341.792 270.82 342.932 269.417 342.932C268.013 342.932 266.875 341.792 266.875 340.392C266.875 338.992 268.013 337.852 269.417 337.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M313.893 337.852C315.296 337.852 316.435 338.992 316.435 340.392C316.435 341.792 315.296 342.932 313.893 342.932C312.49 342.932 311.352 341.792 311.352 340.392C311.352 338.992 312.49 337.852 313.893 337.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M358.378 337.852C359.781 337.852 360.919 338.992 360.919 340.392C360.919 341.792 359.781 342.932 358.378 342.932C356.974 342.932 355.836 341.792 355.836 340.392C355.836 338.992 356.974 337.852 358.378 337.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M402.854 337.852C404.257 337.852 405.396 338.992 405.396 340.392C405.396 341.792 404.257 342.932 402.854 342.932C401.451 342.932 400.312 341.792 400.312 340.392C400.312 338.992 401.451 337.852 402.854 337.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M322.792 346.758C324.195 346.758 325.333 347.898 325.333 349.298C325.333 350.698 324.195 351.838 322.792 351.838C321.388 351.838 320.25 350.698 320.25 349.298C320.25 347.898 321.388 346.758 322.792 346.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M367.268 346.758C368.672 346.758 369.81 347.898 369.81 349.298C369.81 350.698 368.672 351.838 367.268 351.838C365.865 351.838 364.727 350.698 364.727 349.298C364.727 347.898 365.865 346.758 367.268 346.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M287.206 346.758C288.609 346.758 289.747 347.898 289.747 349.298C289.747 350.698 288.609 351.838 287.206 351.838C285.803 351.838 284.664 350.698 284.664 349.298C284.664 347.898 285.803 346.758 287.206 346.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M331.69 346.758C333.093 346.758 334.232 347.898 334.232 349.298C334.232 350.698 333.093 351.838 331.69 351.838C330.287 351.838 329.148 350.698 329.148 349.298C329.148 347.898 330.287 346.758 331.69 346.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M376.167 346.758C377.57 346.758 378.708 347.898 378.708 349.298C378.708 350.698 377.57 351.838 376.167 351.838C374.763 351.838 373.625 350.698 373.625 349.298C373.625 347.898 374.763 346.758 376.167 346.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M296.104 346.758C297.507 346.758 298.646 347.898 298.646 349.298C298.646 350.698 297.507 351.838 296.104 351.838C294.701 351.838 293.562 350.698 293.562 349.298C293.562 347.898 294.701 346.758 296.104 346.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M340.581 346.758C341.984 346.758 343.122 347.898 343.122 349.298C343.122 350.698 341.984 351.838 340.581 351.838C339.178 351.838 338.039 350.698 338.039 349.298C338.039 347.898 339.178 346.758 340.581 346.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M385.065 346.758C386.468 346.758 387.607 347.898 387.607 349.298C387.607 350.698 386.468 351.838 385.065 351.838C383.662 351.838 382.523 350.698 382.523 349.298C382.523 347.898 383.662 346.758 385.065 346.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M305.003 346.758C306.406 346.758 307.544 347.898 307.544 349.298C307.544 350.698 306.406 351.838 305.003 351.838C303.599 351.838 302.461 350.698 302.461 349.298C302.461 347.898 303.599 346.758 305.003 346.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M349.479 346.758C350.882 346.758 352.021 347.898 352.021 349.298C352.021 350.698 350.882 351.838 349.479 351.838C348.076 351.838 346.938 350.698 346.938 349.298C346.938 347.898 348.076 346.758 349.479 346.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M393.956 346.758C395.359 346.758 396.497 347.898 396.497 349.298C396.497 350.698 395.359 351.838 393.956 351.838C392.553 351.838 391.414 350.698 391.414 349.298C391.414 347.898 392.553 346.758 393.956 346.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M313.893 346.758C315.296 346.758 316.435 347.898 316.435 349.298C316.435 350.698 315.296 351.838 313.893 351.838C312.49 351.838 311.352 350.698 311.352 349.298C311.352 347.898 312.49 346.758 313.893 346.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M358.378 346.758C359.781 346.758 360.919 347.898 360.919 349.298C360.919 350.698 359.781 351.838 358.378 351.838C356.974 351.838 355.836 350.698 355.836 349.298C355.836 347.898 356.974 346.758 358.378 346.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M402.854 346.758C404.257 346.758 405.396 347.898 405.396 349.298C405.396 350.698 404.257 351.838 402.854 351.838C401.451 351.838 400.312 350.698 400.312 349.298C400.312 347.898 401.451 346.758 402.854 346.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M367.268 355.672C368.672 355.672 369.81 356.812 369.81 358.212C369.81 359.612 368.672 360.752 367.268 360.752C365.865 360.752 364.727 359.612 364.727 358.212C364.727 356.812 365.865 355.672 367.268 355.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M411.753 355.672C413.156 355.672 414.294 356.812 414.294 358.212C414.294 359.612 413.156 360.752 411.753 360.752C410.349 360.752 409.211 359.612 409.211 358.212C409.211 356.812 410.349 355.672 411.753 355.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M376.167 355.672C377.57 355.672 378.708 356.812 378.708 358.212C378.708 359.612 377.57 360.752 376.167 360.752C374.763 360.752 373.625 359.612 373.625 358.212C373.625 356.812 374.763 355.672 376.167 355.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M420.643 355.672C422.046 355.672 423.185 356.812 423.185 358.212C423.185 359.612 422.046 360.752 420.643 360.752C419.24 360.752 418.102 359.612 418.102 358.212C418.102 356.812 419.24 355.672 420.643 355.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M340.581 355.672C341.984 355.672 343.122 356.812 343.122 358.212C343.122 359.612 341.984 360.752 340.581 360.752C339.178 360.752 338.039 359.612 338.039 358.212C338.039 356.812 339.178 355.672 340.581 355.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M385.065 355.672C386.468 355.672 387.607 356.812 387.607 358.212C387.607 359.612 386.468 360.752 385.065 360.752C383.662 360.752 382.523 359.612 382.523 358.212C382.523 356.812 383.662 355.672 385.065 355.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M429.542 355.672C430.945 355.672 432.083 356.812 432.083 358.212C432.083 359.612 430.945 360.752 429.542 360.752C428.138 360.752 427 359.612 427 358.212C427 356.812 428.138 355.672 429.542 355.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M349.479 355.672C350.882 355.672 352.021 356.812 352.021 358.212C352.021 359.612 350.882 360.752 349.479 360.752C348.076 360.752 346.938 359.612 346.938 358.212C346.938 356.812 348.076 355.672 349.479 355.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M393.956 355.672C395.359 355.672 396.497 356.812 396.497 358.212C396.497 359.612 395.359 360.752 393.956 360.752C392.553 360.752 391.414 359.612 391.414 358.212C391.414 356.812 392.553 355.672 393.956 355.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M438.44 355.672C439.843 355.672 440.982 356.812 440.982 358.212C440.982 359.612 439.843 360.752 438.44 360.752C437.037 360.752 435.898 359.612 435.898 358.212C435.898 356.812 437.037 355.672 438.44 355.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M358.378 355.672C359.781 355.672 360.919 356.812 360.919 358.212C360.919 359.612 359.781 360.752 358.378 360.752C356.974 360.752 355.836 359.612 355.836 358.212C355.836 356.812 356.974 355.672 358.378 355.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M402.854 355.672C404.257 355.672 405.396 356.812 405.396 358.212C405.396 359.612 404.257 360.752 402.854 360.752C401.451 360.752 400.312 359.612 400.312 358.212C400.312 356.812 401.451 355.672 402.854 355.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M367.268 364.578C368.672 364.578 369.81 365.718 369.81 367.118C369.81 368.518 368.672 369.658 367.268 369.658C365.865 369.658 364.727 368.518 364.727 367.118C364.727 365.718 365.865 364.578 367.268 364.578Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M411.753 364.578C413.156 364.578 414.294 365.718 414.294 367.118C414.294 368.518 413.156 369.658 411.753 369.658C410.349 369.658 409.211 368.518 409.211 367.118C409.211 365.718 410.349 364.578 411.753 364.578Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M456.229 364.578C457.632 364.578 458.771 365.718 458.771 367.118C458.771 368.518 457.632 369.658 456.229 369.658C454.826 369.658 453.688 368.518 453.688 367.118C453.688 365.718 454.826 364.578 456.229 364.578Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M376.167 364.578C377.57 364.578 378.708 365.718 378.708 367.118C378.708 368.518 377.57 369.658 376.167 369.658C374.763 369.658 373.625 368.518 373.625 367.118C373.625 365.718 374.763 364.578 376.167 364.578Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M420.643 364.578C422.046 364.578 423.185 365.718 423.185 367.118C423.185 368.518 422.046 369.658 420.643 369.658C419.24 369.658 418.102 368.518 418.102 367.118C418.102 365.718 419.24 364.578 420.643 364.578Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M465.128 364.578C466.531 364.578 467.669 365.718 467.669 367.118C467.669 368.518 466.531 369.658 465.128 369.658C463.724 369.658 462.586 368.518 462.586 367.118C462.586 365.718 463.724 364.578 465.128 364.578Z"
          stroke="transparent" stroke-width="25" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M385.065 364.578C386.468 364.578 387.607 365.718 387.607 367.118C387.607 368.518 386.468 369.658 385.065 369.658C383.662 369.658 382.523 368.518 382.523 367.118C382.523 365.718 383.662 364.578 385.065 364.578Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M429.542 364.578C430.945 364.578 432.083 365.718 432.083 367.118C432.083 368.518 430.945 369.658 429.542 369.658C428.138 369.658 427 368.518 427 367.118C427 365.718 428.138 364.578 429.542 364.578Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M393.956 364.578C395.359 364.578 396.497 365.718 396.497 367.118C396.497 368.518 395.359 369.658 393.956 369.658C392.553 369.658 391.414 368.518 391.414 367.118C391.414 365.718 392.553 364.578 393.956 364.578Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M438.44 364.578C439.843 364.578 440.982 365.718 440.982 367.118C440.982 368.518 439.843 369.658 438.44 369.658C437.037 369.658 435.898 368.518 435.898 367.118C435.898 365.718 437.037 364.578 438.44 364.578Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M358.378 364.578C359.781 364.578 360.919 365.718 360.919 367.118C360.919 368.518 359.781 369.658 358.378 369.658C356.974 369.658 355.836 368.518 355.836 367.118C355.836 365.718 356.974 364.578 358.378 364.578Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M402.854 364.578C404.257 364.578 405.396 365.718 405.396 367.118C405.396 368.518 404.257 369.658 402.854 369.658C401.451 369.658 400.312 368.518 400.312 367.118C400.312 365.718 401.451 364.578 402.854 364.578Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M447.339 364.578C448.742 364.578 449.88 365.718 449.88 367.118C449.88 368.518 448.742 369.658 447.339 369.658C445.935 369.658 444.797 368.518 444.797 367.118C444.797 365.718 445.935 364.578 447.339 364.578Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M456.596 373.484C458 373.484 459.138 374.625 459.138 376.025C459.138 377.425 458 378.565 456.596 378.565C455.193 378.565 454.055 377.425 454.055 376.025C454.055 374.625 455.193 373.484 456.596 373.484Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M429.542 373.484C430.945 373.484 432.083 374.625 432.083 376.025C432.083 377.425 430.945 378.565 429.542 378.565C428.138 378.565 427 377.425 427 376.025C427 374.625 428.138 373.484 429.542 373.484Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M438.44 373.484C439.843 373.484 440.982 374.625 440.982 376.025C440.982 377.425 439.843 378.565 438.44 378.565C437.037 378.565 435.898 377.425 435.898 376.025C435.898 374.625 437.037 373.484 438.44 373.484Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M465.526 378.492C466.929 378.492 468.068 379.632 468.068 381.032C468.068 382.432 466.929 383.572 465.526 383.572C464.123 383.572 462.984 382.432 462.984 381.032C462.984 379.632 464.123 378.492 465.526 378.492Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M420.643 330.828C422.046 330.828 423.185 331.968 423.185 333.368C423.185 334.768 422.046 335.908 420.643 335.908C419.24 335.908 418.102 334.768 418.102 333.368C418.102 331.968 419.24 330.828 420.643 330.828Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M429.542 330.828C430.945 330.828 432.083 331.968 432.083 333.368C432.083 334.768 430.945 335.908 429.542 335.908C428.138 335.908 427 334.768 427 333.368C427 331.968 428.138 330.828 429.542 330.828Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M411.753 330.695C413.156 330.695 414.294 331.835 414.294 333.235C414.294 334.635 413.156 335.776 411.753 335.776C410.349 335.776 409.211 334.635 409.211 333.235C409.211 331.835 410.349 330.695 411.753 330.695Z"
          stroke="transparent" stroke-width="20" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
      </g>
      <g id="sulawesi" :class="[
        'group cursor-pointer transition-colors hover:fill-secondary',
        activeRegion === 'sulawesi' ? 'fill-secondary' : 'fill-[#B8B7B7]'
      ]" @mouseenter="handleClick($event, 'sulawesi')" @click="handleClick($event, 'sulawesi')">
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M665.846 140.453C667.25 140.453 668.388 141.593 668.388 142.993C668.388 144.393 667.25 145.533 665.846 145.533C664.443 145.533 663.305 144.393 663.305 142.993C663.305 141.593 664.443 140.453 665.846 140.453Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M665.799 126.531C667.203 126.531 668.341 127.671 668.341 129.071C668.341 130.471 667.203 131.612 665.799 131.612C664.396 131.612 663.258 130.471 663.258 129.071C663.258 127.671 664.396 126.531 665.799 126.531Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M589.667 195.312C591.07 195.312 592.208 196.454 592.208 197.854C592.208 199.254 591.07 200.394 589.667 200.394C588.263 200.394 587.125 199.254 587.125 197.854C587.125 196.454 588.263 195.312 589.667 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M571.87 195.312C573.273 195.312 574.412 196.454 574.412 197.854C574.412 199.254 573.273 200.394 571.87 200.394C570.467 200.394 569.328 199.254 569.328 197.854C569.328 196.454 570.467 195.312 571.87 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M580.768 195.312C582.172 195.312 583.31 196.454 583.31 197.854C583.31 199.254 582.172 200.394 580.768 200.394C579.365 200.394 578.227 199.254 578.227 197.854C578.227 196.454 579.365 195.312 580.768 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M589.667 204.219C591.07 204.219 592.208 205.359 592.208 206.759C592.208 208.159 591.07 209.299 589.667 209.299C588.263 209.299 587.125 208.159 587.125 206.759C587.125 205.359 588.263 204.219 589.667 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M571.87 204.219C573.273 204.219 574.412 205.359 574.412 206.759C574.412 208.159 573.273 209.299 571.87 209.299C570.467 209.299 569.328 208.159 569.328 206.759C569.328 205.359 570.467 204.219 571.87 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M580.768 204.219C582.172 204.219 583.31 205.359 583.31 206.759C583.31 208.159 582.172 209.299 580.768 209.299C579.365 209.299 578.227 208.159 578.227 206.759C578.227 205.359 579.365 204.219 580.768 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M589.667 213.125C591.07 213.125 592.208 214.265 592.208 215.665C592.208 217.065 591.07 218.205 589.667 218.205C588.263 218.205 587.125 217.065 587.125 215.665C587.125 214.265 588.263 213.125 589.667 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M571.87 213.125C573.273 213.125 574.412 214.265 574.412 215.665C574.412 217.065 573.273 218.205 571.87 218.205C570.467 218.205 569.328 217.065 569.328 215.665C569.328 214.265 570.467 213.125 571.87 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M580.768 213.125C582.172 213.125 583.31 214.265 583.31 215.665C583.31 217.065 582.172 218.205 580.768 218.205C579.365 218.205 578.227 217.065 578.227 215.665C578.227 214.265 579.365 213.125 580.768 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M571.87 222.039C573.273 222.039 574.412 223.179 574.412 224.579C574.412 225.979 573.273 227.119 571.87 227.119C570.467 227.119 569.328 225.979 569.328 224.579C569.328 223.179 570.467 222.039 571.87 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M580.768 222.039C582.172 222.039 583.31 223.179 583.31 224.579C583.31 225.979 582.172 227.119 580.768 227.119C579.365 227.119 578.227 225.979 578.227 224.579C578.227 223.179 579.365 222.039 580.768 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M571.87 230.945C573.273 230.945 574.412 232.085 574.412 233.485C574.412 234.885 573.273 236.026 571.87 236.026C570.467 236.026 569.328 234.885 569.328 233.485C569.328 232.085 570.467 230.945 571.87 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M580.768 230.945C582.172 230.945 583.31 232.085 583.31 233.485C583.31 234.885 582.172 236.026 580.768 236.026C579.365 236.026 578.227 234.885 578.227 233.485C578.227 232.085 579.365 230.945 580.768 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M571.87 239.852C573.273 239.852 574.412 240.992 574.412 242.392C574.412 243.792 573.273 244.932 571.87 244.932C570.467 244.932 569.328 243.792 569.328 242.392C569.328 240.992 570.467 239.852 571.87 239.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M580.768 239.852C582.172 239.852 583.31 240.992 583.31 242.392C583.31 243.792 582.172 244.932 580.768 244.932C579.365 244.932 578.227 243.792 578.227 242.392C578.227 240.992 579.365 239.852 580.768 239.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M571.87 248.758C573.273 248.758 574.412 249.898 574.412 251.298C574.412 252.698 573.273 253.838 571.87 253.838C570.467 253.838 569.328 252.698 569.328 251.298C569.328 249.898 570.467 248.758 571.87 248.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M580.768 248.758C582.172 248.758 583.31 249.898 583.31 251.298C583.31 252.698 582.172 253.838 580.768 253.838C579.365 253.838 578.227 252.698 578.227 251.298C578.227 249.898 579.365 248.758 580.768 248.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M571.87 257.664C573.273 257.664 574.412 258.804 574.412 260.204C574.412 261.604 573.273 262.744 571.87 262.744C570.467 262.744 569.328 261.604 569.328 260.204C569.328 258.804 570.467 257.664 571.87 257.664Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M580.768 257.664C582.172 257.664 583.31 258.804 583.31 260.204C583.31 261.604 582.172 262.744 580.768 262.744C579.365 262.744 578.227 261.604 578.227 260.204C578.227 258.804 579.365 257.664 580.768 257.664Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M571.87 266.578C573.273 266.578 574.412 267.718 574.412 269.118C574.412 270.518 573.273 271.658 571.87 271.658C570.467 271.658 569.328 270.518 569.328 269.118C569.328 267.718 570.467 266.578 571.87 266.578Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M580.768 266.578C582.172 266.578 583.31 267.718 583.31 269.118C583.31 270.518 582.172 271.658 580.768 271.658C579.365 271.658 578.227 270.518 578.227 269.118C578.227 267.718 579.365 266.578 580.768 266.578Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M571.87 275.484C573.273 275.484 574.412 276.625 574.412 278.025C574.412 279.425 573.273 280.565 571.87 280.565C570.467 280.565 569.328 279.425 569.328 278.025C569.328 276.625 570.467 275.484 571.87 275.484Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M580.768 275.484C582.172 275.484 583.31 276.625 583.31 278.025C583.31 279.425 582.172 280.565 580.768 280.565C579.365 280.565 578.227 279.425 578.227 278.025C578.227 276.625 579.365 275.484 580.768 275.484Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M571.87 284.398C573.273 284.398 574.412 285.539 574.412 286.939C574.412 288.339 573.273 289.479 571.87 289.479C570.467 289.479 569.328 288.339 569.328 286.939C569.328 285.539 570.467 284.398 571.87 284.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M580.768 284.398C582.172 284.398 583.31 285.539 583.31 286.939C583.31 288.339 582.172 289.479 580.768 289.479C579.365 289.479 578.227 288.339 578.227 286.939C578.227 285.539 579.365 284.398 580.768 284.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M635.339 293.305C636.742 293.305 637.88 294.445 637.88 295.845C637.88 297.245 636.742 298.385 635.339 298.385C633.935 298.385 632.797 297.245 632.797 295.845C632.797 294.445 633.935 293.305 635.339 293.305Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M699.768 78.3594C701.172 78.3594 702.31 79.4995 702.31 80.8995C702.31 82.2995 701.172 83.4396 699.768 83.4396C698.365 83.4396 697.227 82.2995 697.227 80.8995C697.227 79.4995 698.365 78.3594 699.768 78.3594Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M696.417 106.219C697.82 106.219 698.958 107.359 698.958 108.759C698.958 110.159 697.82 111.299 696.417 111.299C695.013 111.299 693.875 110.159 693.875 108.759C693.875 107.359 695.013 106.219 696.417 106.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M687.518 115.125C688.922 115.125 690.06 116.265 690.06 117.665C690.06 119.065 688.922 120.205 687.518 120.205C686.115 120.205 684.977 119.065 684.977 117.665C684.977 116.265 686.115 115.125 687.518 115.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M695.682 115.125C697.086 115.125 698.224 116.265 698.224 117.665C698.224 119.065 697.086 120.205 695.682 120.205C694.279 120.205 693.141 119.065 693.141 117.665C693.141 116.265 694.279 115.125 695.682 115.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M678.62 124.039C680.023 124.039 681.161 125.179 681.161 126.579C681.161 127.979 680.023 129.119 678.62 129.119C677.217 129.119 676.078 127.979 676.078 126.579C676.078 125.179 677.217 124.039 678.62 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M687.518 124.039C688.922 124.039 690.06 125.179 690.06 126.579C690.06 127.979 688.922 129.119 687.518 129.119C686.115 129.119 684.977 127.979 684.977 126.579C684.977 125.179 686.115 124.039 687.518 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M678.62 132.945C680.023 132.945 681.161 134.085 681.161 135.485C681.161 136.885 680.023 138.026 678.62 138.026C677.217 138.026 676.078 136.885 676.078 135.485C676.078 134.085 677.217 132.945 678.62 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M554.081 222.039C555.484 222.039 556.622 223.179 556.622 224.579C556.622 225.979 555.484 227.119 554.081 227.119C552.678 227.119 551.539 225.979 551.539 224.579C551.539 223.179 552.678 222.039 554.081 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M554.081 230.945C555.484 230.945 556.622 232.085 556.622 233.485C556.622 234.885 555.484 236.026 554.081 236.026C552.678 236.026 551.539 234.885 551.539 233.485C551.539 232.085 552.678 230.945 554.081 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M554.081 239.852C555.484 239.852 556.622 240.992 556.622 242.392C556.622 243.792 555.484 244.932 554.081 244.932C552.678 244.932 551.539 243.792 551.539 242.392C551.539 240.992 552.678 239.852 554.081 239.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M598.557 115.125C599.961 115.125 601.099 116.265 601.099 117.665C601.099 119.065 599.961 120.205 598.557 120.205C597.154 120.205 596.016 119.065 596.016 117.665C596.016 116.265 597.154 115.125 598.557 115.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M607.323 115.391C608.726 115.391 609.865 116.531 609.865 117.931C609.865 119.331 608.726 120.471 607.323 120.471C605.92 120.471 604.781 119.331 604.781 117.931C604.781 116.531 605.92 115.391 607.323 115.391Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M634.143 124.039C635.546 124.039 636.685 125.179 636.685 126.579C636.685 127.979 635.546 129.119 634.143 129.119C632.74 129.119 631.602 127.979 631.602 126.579C631.602 125.179 632.74 124.039 634.143 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M598.557 124.039C599.961 124.039 601.099 125.179 601.099 126.579C601.099 127.979 599.961 129.119 598.557 129.119C597.154 129.119 596.016 127.979 596.016 126.579C596.016 125.179 597.154 124.039 598.557 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M607.456 124.039C608.859 124.039 609.997 125.179 609.997 126.579C609.997 127.979 608.859 129.119 607.456 129.119C606.052 129.119 604.914 127.979 604.914 126.579C604.914 125.179 606.052 124.039 607.456 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M616.354 124.039C617.757 124.039 618.896 125.179 618.896 126.579C618.896 127.979 617.757 129.119 616.354 129.119C614.951 129.119 613.812 127.979 613.812 126.579C613.812 125.179 614.951 124.039 616.354 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M625.245 124.039C626.648 124.039 627.786 125.179 627.786 126.579C627.786 127.979 626.648 129.119 625.245 129.119C623.842 129.119 622.703 127.979 622.703 126.579C622.703 125.179 623.842 124.039 625.245 124.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M589.667 132.945C591.07 132.945 592.208 134.085 592.208 135.485C592.208 136.885 591.07 138.026 589.667 138.026C588.263 138.026 587.125 136.885 587.125 135.485C587.125 134.085 588.263 132.945 589.667 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M634.143 132.945C635.546 132.945 636.685 134.085 636.685 135.485C636.685 136.885 635.546 138.026 634.143 138.026C632.74 138.026 631.602 136.885 631.602 135.485C631.602 134.085 632.74 132.945 634.143 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M598.557 132.945C599.961 132.945 601.099 134.085 601.099 135.485C601.099 136.885 599.961 138.026 598.557 138.026C597.154 138.026 596.016 136.885 596.016 135.485C596.016 134.085 597.154 132.945 598.557 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M643.042 132.945C644.445 132.945 645.583 134.085 645.583 135.485C645.583 136.885 644.445 138.026 643.042 138.026C641.638 138.026 640.5 136.885 640.5 135.485C640.5 134.085 641.638 132.945 643.042 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M607.456 132.945C608.859 132.945 609.997 134.085 609.997 135.485C609.997 136.885 608.859 138.026 607.456 138.026C606.052 138.026 604.914 136.885 604.914 135.485C604.914 134.085 606.052 132.945 607.456 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M651.932 132.945C653.336 132.945 654.474 134.085 654.474 135.485C654.474 136.885 653.336 138.026 651.932 138.026C650.529 138.026 649.391 136.885 649.391 135.485C649.391 134.085 650.529 132.945 651.932 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M616.354 132.945C617.757 132.945 618.896 134.085 618.896 135.485C618.896 136.885 617.757 138.026 616.354 138.026C614.951 138.026 613.812 136.885 613.812 135.485C613.812 134.085 614.951 132.945 616.354 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M660.831 132.945C662.234 132.945 663.372 134.085 663.372 135.485C663.372 136.885 662.234 138.026 660.831 138.026C659.428 138.026 658.289 136.885 658.289 135.485C658.289 134.085 659.428 132.945 660.831 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M654.237 125.234C655.64 125.234 656.779 126.375 656.779 127.775C656.779 129.175 655.64 130.315 654.237 130.315C652.834 130.315 651.695 129.175 651.695 127.775C651.695 126.375 652.834 125.234 654.237 125.234Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M656.948 140.453C658.351 140.453 659.49 141.593 659.49 142.993C659.49 144.393 658.351 145.533 656.948 145.533C655.545 145.533 654.406 144.393 654.406 142.993C654.406 141.593 655.545 140.453 656.948 140.453Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M580.768 132.945C582.172 132.945 583.31 134.085 583.31 135.485C583.31 136.885 582.172 138.026 580.768 138.026C579.365 138.026 578.227 136.885 578.227 135.485C578.227 134.085 579.365 132.945 580.768 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M625.245 132.945C626.648 132.945 627.786 134.085 627.786 135.485C627.786 136.885 626.648 138.026 625.245 138.026C623.842 138.026 622.703 136.885 622.703 135.485C622.703 134.085 623.842 132.945 625.245 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M669.729 132.945C671.132 132.945 672.271 134.085 672.271 135.485C672.271 136.885 671.132 138.026 669.729 138.026C668.326 138.026 667.188 136.885 667.188 135.485C667.188 134.085 668.326 132.945 669.729 132.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M580.768 141.859C582.172 141.859 583.31 143 583.31 144.4C583.31 145.8 582.172 146.94 580.768 146.94C579.365 146.94 578.227 145.8 578.227 144.4C578.227 143 579.365 141.859 580.768 141.859Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M571.87 150.766C573.273 150.766 574.412 151.906 574.412 153.306C574.412 154.706 573.273 155.846 571.87 155.846C570.467 155.846 569.328 154.706 569.328 153.306C569.328 151.906 570.467 150.766 571.87 150.766Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M578.05 150.766C579.453 150.766 580.591 151.906 580.591 153.306C580.591 154.706 579.453 155.846 578.05 155.846C576.646 155.846 575.508 154.706 575.508 153.306C575.508 151.906 576.646 150.766 578.05 150.766Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M578.05 159.672C579.453 159.672 580.591 160.812 580.591 162.212C580.591 163.612 579.453 164.752 578.05 164.752C576.646 164.752 575.508 163.612 575.508 162.212C575.508 160.812 576.646 159.672 578.05 159.672Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M634.143 168.586C635.546 168.586 636.685 169.726 636.685 171.126C636.685 172.526 635.546 173.666 634.143 173.666C632.74 173.666 631.602 172.526 631.602 171.126C631.602 169.726 632.74 168.586 634.143 168.586Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M643.042 168.586C644.445 168.586 645.583 169.726 645.583 171.126C645.583 172.526 644.445 173.666 643.042 173.666C641.638 173.666 640.5 172.526 640.5 171.126C640.5 169.726 641.638 168.586 643.042 168.586Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M651.932 168.586C653.336 168.586 654.474 169.726 654.474 171.126C654.474 172.526 653.336 173.666 651.932 173.666C650.529 173.666 649.391 172.526 649.391 171.126C649.391 169.726 650.529 168.586 651.932 168.586Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M571.87 168.586C573.273 168.586 574.412 169.726 574.412 171.126C574.412 172.526 573.273 173.666 571.87 173.666C570.467 173.666 569.328 172.526 569.328 171.126C569.328 169.726 570.467 168.586 571.87 168.586Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M580.768 168.586C582.172 168.586 583.31 169.726 583.31 171.126C583.31 172.526 582.172 173.666 580.768 173.666C579.365 173.666 578.227 172.526 578.227 171.126C578.227 169.726 579.365 168.586 580.768 168.586Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M589.667 177.492C591.07 177.492 592.208 178.632 592.208 180.032C592.208 181.432 591.07 182.572 589.667 182.572C588.263 182.572 587.125 181.432 587.125 180.032C587.125 178.632 588.263 177.492 589.667 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M634.143 177.492C635.546 177.492 636.685 178.632 636.685 180.032C636.685 181.432 635.546 182.572 634.143 182.572C632.74 182.572 631.602 181.432 631.602 180.032C631.602 178.632 632.74 177.492 634.143 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M598.557 177.492C599.961 177.492 601.099 178.632 601.099 180.032C601.099 181.432 599.961 182.572 598.557 182.572C597.154 182.572 596.016 181.432 596.016 180.032C596.016 178.632 597.154 177.492 598.557 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M607.456 177.492C608.859 177.492 609.997 178.632 609.997 180.032C609.997 181.432 608.859 182.572 607.456 182.572C606.052 182.572 604.914 181.432 604.914 180.032C604.914 178.632 606.052 177.492 607.456 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M571.87 177.492C573.273 177.492 574.412 178.632 574.412 180.032C574.412 181.432 573.273 182.572 571.87 182.572C570.467 182.572 569.328 181.432 569.328 180.032C569.328 178.632 570.467 177.492 571.87 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M616.354 177.492C617.757 177.492 618.896 178.632 618.896 180.032C618.896 181.432 617.757 182.572 616.354 182.572C614.951 182.572 613.812 181.432 613.812 180.032C613.812 178.632 614.951 177.492 616.354 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M580.768 177.492C582.172 177.492 583.31 178.632 583.31 180.032C583.31 181.432 582.172 182.572 580.768 182.572C579.365 182.572 578.227 181.432 578.227 180.032C578.227 178.632 579.365 177.492 580.768 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M625.245 177.492C626.648 177.492 627.786 178.632 627.786 180.032C627.786 181.432 626.648 182.572 625.245 182.572C623.842 182.572 622.703 181.432 622.703 180.032C622.703 178.632 623.842 177.492 625.245 177.492Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M589.667 186.398C591.07 186.398 592.208 187.539 592.208 188.939C592.208 190.339 591.07 191.479 589.667 191.479C588.263 191.479 587.125 190.339 587.125 188.939C587.125 187.539 588.263 186.398 589.667 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M634.143 186.398C635.546 186.398 636.685 187.539 636.685 188.939C636.685 190.339 635.546 191.479 634.143 191.479C632.74 191.479 631.602 190.339 631.602 188.939C631.602 187.539 632.74 186.398 634.143 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M598.557 186.398C599.961 186.398 601.099 187.539 601.099 188.939C601.099 190.339 599.961 191.479 598.557 191.479C597.154 191.479 596.016 190.339 596.016 188.939C596.016 187.539 597.154 186.398 598.557 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M644.557 186.398C645.961 186.398 647.099 187.539 647.099 188.939C647.099 190.339 645.961 191.479 644.557 191.479C643.154 191.479 642.016 190.339 642.016 188.939C642.016 187.539 643.154 186.398 644.557 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M607.456 186.398C608.859 186.398 609.997 187.539 609.997 188.939C609.997 190.339 608.859 191.479 607.456 191.479C606.052 191.479 604.914 190.339 604.914 188.939C604.914 187.539 606.052 186.398 607.456 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M651.932 186.398C653.336 186.398 654.474 187.539 654.474 188.939C654.474 190.339 653.336 191.479 651.932 191.479C650.529 191.479 649.391 190.339 649.391 188.939C649.391 187.539 650.529 186.398 651.932 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M571.87 186.398C573.273 186.398 574.412 187.539 574.412 188.939C574.412 190.339 573.273 191.479 571.87 191.479C570.467 191.479 569.328 190.339 569.328 188.939C569.328 187.539 570.467 186.398 571.87 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M616.354 186.398C617.757 186.398 618.896 187.539 618.896 188.939C618.896 190.339 617.757 191.479 616.354 191.479C614.951 191.479 613.812 190.339 613.812 188.939C613.812 187.539 614.951 186.398 616.354 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M648.448 179.969C649.851 179.969 650.99 181.109 650.99 182.509C650.99 183.909 649.851 185.049 648.448 185.049C647.045 185.049 645.906 183.909 645.906 182.509C645.906 181.109 647.045 179.969 648.448 179.969Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M580.768 186.398C582.172 186.398 583.31 187.539 583.31 188.939C583.31 190.339 582.172 191.479 580.768 191.479C579.365 191.479 578.227 190.339 578.227 188.939C578.227 187.539 579.365 186.398 580.768 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M625.245 186.398C626.648 186.398 627.786 187.539 627.786 188.939C627.786 190.339 626.648 191.479 625.245 191.479C623.842 191.479 622.703 190.339 622.703 188.939C622.703 187.539 623.842 186.398 625.245 186.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M598.557 195.312C599.961 195.312 601.099 196.454 601.099 197.854C601.099 199.254 599.961 200.394 598.557 200.394C597.154 200.394 596.016 199.254 596.016 197.854C596.016 196.454 597.154 195.312 598.557 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M607.456 195.312C608.859 195.312 609.997 196.454 609.997 197.854C609.997 199.254 608.859 200.394 607.456 200.394C606.052 200.394 604.914 199.254 604.914 197.854C604.914 196.454 606.052 195.312 607.456 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M616.354 195.312C617.757 195.312 618.896 196.454 618.896 197.854C618.896 199.254 617.757 200.394 616.354 200.394C614.951 200.394 613.812 199.254 613.812 197.854C613.812 196.454 614.951 195.312 616.354 195.312Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M598.557 204.219C599.961 204.219 601.099 205.359 601.099 206.759C601.099 208.159 599.961 209.299 598.557 209.299C597.154 209.299 596.016 208.159 596.016 206.759C596.016 205.359 597.154 204.219 598.557 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M562.979 204.219C564.382 204.219 565.521 205.359 565.521 206.759C565.521 208.159 564.382 209.299 562.979 209.299C561.576 209.299 560.438 208.159 560.438 206.759C560.438 205.359 561.576 204.219 562.979 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M607.456 204.219C608.859 204.219 609.997 205.359 609.997 206.759C609.997 208.159 608.859 209.299 607.456 209.299C606.052 209.299 604.914 208.159 604.914 206.759C604.914 205.359 606.052 204.219 607.456 204.219Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M598.557 213.125C599.961 213.125 601.099 214.265 601.099 215.665C601.099 217.065 599.961 218.205 598.557 218.205C597.154 218.205 596.016 217.065 596.016 215.665C596.016 214.265 597.154 213.125 598.557 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M562.979 213.125C564.382 213.125 565.521 214.265 565.521 215.665C565.521 217.065 564.382 218.205 562.979 218.205C561.576 218.205 560.438 217.065 560.438 215.665C560.438 214.265 561.576 213.125 562.979 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M607.456 213.125C608.859 213.125 609.997 214.265 609.997 215.665C609.997 217.065 608.859 218.205 607.456 218.205C606.052 218.205 604.914 217.065 604.914 215.665C604.914 214.265 606.052 213.125 607.456 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M616.354 213.125C617.757 213.125 618.896 214.265 618.896 215.665C618.896 217.065 617.757 218.205 616.354 218.205C614.951 218.205 613.812 217.065 613.812 215.665C613.812 214.265 614.951 213.125 616.354 213.125Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M562.979 222.039C564.382 222.039 565.521 223.179 565.521 224.579C565.521 225.979 564.382 227.119 562.979 227.119C561.576 227.119 560.438 225.979 560.438 224.579C560.438 223.179 561.576 222.039 562.979 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M607.456 222.039C608.859 222.039 609.997 223.179 609.997 224.579C609.997 225.979 608.859 227.119 607.456 227.119C606.052 227.119 604.914 225.979 604.914 224.579C604.914 223.179 606.052 222.039 607.456 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M616.354 222.039C617.757 222.039 618.896 223.179 618.896 224.579C618.896 225.979 617.757 227.119 616.354 227.119C614.951 227.119 613.812 225.979 613.812 224.579C613.812 223.179 614.951 222.039 616.354 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M625.245 222.039C626.648 222.039 627.786 223.179 627.786 224.579C627.786 225.979 626.648 227.119 625.245 227.119C623.842 227.119 622.703 225.979 622.703 224.579C622.703 223.179 623.842 222.039 625.245 222.039Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M562.979 230.945C564.382 230.945 565.521 232.085 565.521 233.485C565.521 234.885 564.382 236.026 562.979 236.026C561.576 236.026 560.438 234.885 560.438 233.485C560.438 232.085 561.576 230.945 562.979 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M607.456 230.945C608.859 230.945 609.997 232.085 609.997 233.485C609.997 234.885 608.859 236.026 607.456 236.026C606.052 236.026 604.914 234.885 604.914 233.485C604.914 232.085 606.052 230.945 607.456 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M616.354 230.945C617.757 230.945 618.896 232.085 618.896 233.485C618.896 234.885 617.757 236.026 616.354 236.026C614.951 236.026 613.812 234.885 613.812 233.485C613.812 232.085 614.951 230.945 616.354 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M625.245 230.945C626.648 230.945 627.786 232.085 627.786 233.485C627.786 234.885 626.648 236.026 625.245 236.026C623.842 236.026 622.703 234.885 622.703 233.485C622.703 232.085 623.842 230.945 625.245 230.945Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M599.331 239.852C600.734 239.852 601.872 240.992 601.872 242.392C601.872 243.792 600.734 244.932 599.331 244.932C597.927 244.932 596.789 243.792 596.789 242.392C596.789 240.992 597.927 239.852 599.331 239.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M563.37 239.523C564.773 239.523 565.911 240.664 565.911 242.064C565.911 243.464 564.773 244.604 563.37 244.604C561.967 244.604 560.828 243.464 560.828 242.064C560.828 240.664 561.967 239.523 563.37 239.523Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M607.456 239.852C608.859 239.852 609.997 240.992 609.997 242.392C609.997 243.792 608.859 244.932 607.456 244.932C606.052 244.932 604.914 243.792 604.914 242.392C604.914 240.992 606.052 239.852 607.456 239.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M616.354 239.852C617.757 239.852 618.896 240.992 618.896 242.392C618.896 243.792 617.757 244.932 616.354 244.932C614.951 244.932 613.812 243.792 613.812 242.392C613.812 240.992 614.951 239.852 616.354 239.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M625.245 239.852C626.648 239.852 627.786 240.992 627.786 242.392C627.786 243.792 626.648 244.932 625.245 244.932C623.842 244.932 622.703 243.792 622.703 242.392C622.703 240.992 623.842 239.852 625.245 239.852Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M607.456 248.758C608.859 248.758 609.997 249.898 609.997 251.298C609.997 252.698 608.859 253.838 607.456 253.838C606.052 253.838 604.914 252.698 604.914 251.298C604.914 249.898 606.052 248.758 607.456 248.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M616.354 248.758C617.757 248.758 618.896 249.898 618.896 251.298C618.896 252.698 617.757 253.838 616.354 253.838C614.951 253.838 613.812 252.698 613.812 251.298C613.812 249.898 614.951 248.758 616.354 248.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M625.245 248.758C626.648 248.758 627.786 249.898 627.786 251.298C627.786 252.698 626.648 253.838 625.245 253.838C623.842 253.838 622.703 252.698 622.703 251.298C622.703 249.898 623.842 248.758 625.245 248.758Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M634.143 257.664C635.546 257.664 636.685 258.804 636.685 260.204C636.685 261.604 635.546 262.744 634.143 262.744C632.74 262.744 631.602 261.604 631.602 260.204C631.602 258.804 632.74 257.664 634.143 257.664Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M643.042 257.664C644.445 257.664 645.583 258.804 645.583 260.204C645.583 261.604 644.445 262.744 643.042 262.744C641.638 262.744 640.5 261.604 640.5 260.204C640.5 258.804 641.638 257.664 643.042 257.664Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M616.354 257.664C617.757 257.664 618.896 258.804 618.896 260.204C618.896 261.604 617.757 262.744 616.354 262.744C614.951 262.744 613.812 261.604 613.812 260.204C613.812 258.804 614.951 257.664 616.354 257.664Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M625.245 257.664C626.648 257.664 627.786 258.804 627.786 260.204C627.786 261.604 626.648 262.744 625.245 262.744C623.842 262.744 622.703 261.604 622.703 260.204C622.703 258.804 623.842 257.664 625.245 257.664Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M616.354 266.578C617.757 266.578 618.896 267.718 618.896 269.118C618.896 270.518 617.757 271.658 616.354 271.658C614.951 271.658 613.812 270.518 613.812 269.118C613.812 267.718 614.951 266.578 616.354 266.578Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M634.143 275.484C635.546 275.484 636.685 276.625 636.685 278.025C636.685 279.425 635.546 280.565 634.143 280.565C632.74 280.565 631.602 279.425 631.602 278.025C631.602 276.625 632.74 275.484 634.143 275.484Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M643.042 275.484C644.445 275.484 645.583 276.625 645.583 278.025C645.583 279.425 644.445 280.565 643.042 280.565C641.638 280.565 640.5 279.425 640.5 278.025C640.5 276.625 641.638 275.484 643.042 275.484Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M647.104 265.258C648.507 265.258 649.646 266.398 649.646 267.798C649.646 269.198 648.507 270.338 647.104 270.338C645.701 270.338 644.562 269.198 644.562 267.798C644.562 266.398 645.701 265.258 647.104 265.258Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M616.315 274.141C617.718 274.141 618.857 275.281 618.857 276.681C618.857 278.081 617.718 279.221 616.315 279.221C614.912 279.221 613.773 278.081 613.773 276.681C613.773 275.281 614.912 274.141 616.315 274.141Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M634.143 284.398C635.546 284.398 636.685 285.539 636.685 286.939C636.685 288.339 635.546 289.479 634.143 289.479C632.74 289.479 631.602 288.339 631.602 286.939C631.602 285.539 632.74 284.398 634.143 284.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M643.042 284.398C644.445 284.398 645.583 285.539 645.583 286.939C645.583 288.339 644.445 289.479 643.042 289.479C641.638 289.479 640.5 288.339 640.5 286.939C640.5 285.539 641.638 284.398 643.042 284.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M619.987 284.398C621.39 284.398 622.529 285.539 622.529 286.939C622.529 288.339 621.39 289.479 619.987 289.479C618.584 289.479 617.445 288.339 617.445 286.939C617.445 285.539 618.584 284.398 619.987 284.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M562.979 293.305C564.382 293.305 565.521 294.445 565.521 295.845C565.521 297.245 564.382 298.385 562.979 298.385C561.576 298.385 560.438 297.245 560.438 295.845C560.438 294.445 561.576 293.305 562.979 293.305Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M571.87 293.305C573.273 293.305 574.412 294.445 574.412 295.845C574.412 297.245 573.273 298.385 571.87 298.385C570.467 298.385 569.328 297.245 569.328 295.845C569.328 294.445 570.467 293.305 571.87 293.305Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M580.768 293.305C582.172 293.305 583.31 294.445 583.31 295.845C583.31 297.245 582.172 298.385 580.768 298.385C579.365 298.385 578.227 297.245 578.227 295.845C578.227 294.445 579.365 293.305 580.768 293.305Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M582.143 311.203C583.547 311.203 584.685 312.343 584.685 313.743C584.685 315.143 583.547 316.283 582.143 316.283C580.74 316.283 579.602 315.143 579.602 313.743C579.602 312.343 580.74 311.203 582.143 311.203Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M561.214 284.398C562.617 284.398 563.755 285.539 563.755 286.939C563.755 288.339 562.617 289.479 561.214 289.479C559.81 289.479 558.672 288.339 558.672 286.939C558.672 285.539 559.81 284.398 561.214 284.398Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M625.245 265.211C626.648 265.211 627.786 266.351 627.786 267.751C627.786 269.151 626.648 270.291 625.245 270.291C623.842 270.291 622.703 269.151 622.703 267.751C622.703 266.351 623.842 265.211 625.245 265.211Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
      </g>
      <g id="batam" :class="[
        'group cursor-pointer transition-colors hover:fill-secondary',
        activeRegion === 'batam' ? 'fill-secondary' : 'fill-[#B8B7B7]'
      ]" @mouseenter="handleClick($event, 'batam')" @click="handleClick($event, 'batam')">
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M197.542 101C198.945 101 200.083 102.14 200.083 103.54C200.083 104.94 198.945 106.08 197.542 106.08C196.138 106.08 195 104.94 195 103.54C195 102.14 196.138 101 197.542 101Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M197.542 92C198.945 92 200.083 93.1401 200.083 94.5401C200.083 95.9401 198.945 97.0803 197.542 97.0803C196.138 97.0803 195 95.9401 195 94.5401C195 93.1401 196.138 92 197.542 92Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M187.542 101C188.945 101 190.083 102.14 190.083 103.54C190.083 104.94 188.945 106.08 187.542 106.08C186.138 106.08 185 104.94 185 103.54C185 102.14 186.138 101 187.542 101Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M187.542 92C188.945 92 190.083 93.1401 190.083 94.5401C190.083 95.9401 188.945 97.0803 187.542 97.0803C186.138 97.0803 185 95.9401 185 94.5401C185 93.1401 186.138 92 187.542 92Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M207.081 101C208.484 101 209.622 102.14 209.622 103.54C209.622 104.94 208.484 106.08 207.081 106.08C205.678 106.08 204.539 104.94 204.539 103.54C204.539 102.14 205.678 101 207.081 101Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M216.542 101C217.945 101 219.083 102.14 219.083 103.54C219.083 104.94 217.945 106.08 216.542 106.08C215.138 106.08 214 104.94 214 103.54C214 102.14 215.138 101 216.542 101Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M207.081 112C208.484 112 209.622 113.14 209.622 114.54C209.622 115.94 208.484 117.08 207.081 117.08C205.678 117.08 204.539 115.94 204.539 114.54C204.539 113.14 205.678 112 207.081 112Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M216.542 112C217.945 112 219.083 113.14 219.083 114.54C219.083 115.94 217.945 117.08 216.542 117.08C215.138 117.08 214 115.94 214 114.54C214 113.14 215.138 112 216.542 112Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M197.542 112C198.945 112 200.083 113.14 200.083 114.54C200.083 115.94 198.945 117.08 197.542 117.08C196.138 117.08 195 115.94 195 114.54C195 113.14 196.138 112 197.542 112Z"
          stroke="transparent" stroke-width="40" stroke-linejoin="round" stroke-linecap="round"
          pointer-events="stroke" />
      </g>
    </g>
    <defs>
      <clipPath id="clip0_6907_11106">
        <rect width="1037" height="440" fill="white" />
      </clipPath>
    </defs>
  </svg>
</template>